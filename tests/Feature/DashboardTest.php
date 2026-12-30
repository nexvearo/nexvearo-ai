<?php

namespace Tests\Feature;

use App\Models\Allocation;
use App\Models\ComputePool;
use App\Models\GpuNode;
use App\Models\User;
use App\Models\WorkloadRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $manager;
    private User $engineer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@nexvearo.test',
            'password' => Hash::make('Secret@123'),
            'role' => 'admin',
            'department' => 'Infra',
            'is_active' => true,
        ]);

        $this->manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@nexvearo.test',
            'password' => Hash::make('Secret@123'),
            'role' => 'manager',
            'department' => 'Ops',
            'is_active' => true,
        ]);

        $this->engineer = User::create([
            'name' => 'Engineer User',
            'email' => 'engineer@nexvearo.test',
            'password' => Hash::make('Secret@123'),
            'role' => 'engineer',
            'department' => 'ML',
            'is_active' => true,
        ]);
    }

    public function test_unauthenticated_dashboard_redirects_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('Welcome to Nexvearo!');
    }

    public function test_valid_login_authenticates_and_logs_activity(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@nexvearo.test',
            'password' => 'Secret@123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->admin);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id,
            'action' => 'auth.login',
        ]);
    }

    public function test_all_dashboard_pages_render_for_admin(): void
    {
        $this->actingAs($this->admin);

        foreach ([
            '/dashboard',
            '/dashboard/gpu-nodes',
            '/dashboard/compute-pools',
            '/dashboard/workloads',
            '/dashboard/allocations',
            '/dashboard/reports',
            '/dashboard/users',
            '/dashboard/activity-logs',
            '/dashboard/inquiries',
        ] as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_full_pool_node_workload_allocation_lifecycle(): void
    {
        // Admin creates compute pool
        $this->actingAs($this->admin)->post('/dashboard/compute-pools', [
            'name' => 'Lifecycle-Pool',
            'code' => 'POOL-LF-01',
            'cluster_name' => 'test-cluster-01',
            'environment' => 'production',
            'department' => 'Foundation Models',
            'region' => 'San Francisco, USA',
            'capacity_limit' => 16,
            'manager_id' => $this->manager->id,
            'status' => 'active',
        ])->assertRedirect(route('dashboard.compute-pools.index'));

        $pool = ComputePool::where('code', 'POOL-LF-01')->firstOrFail();

        // Admin registers GPU node
        $this->actingAs($this->admin)->post('/dashboard/gpu-nodes', [
            'compute_pool_id' => $pool->id,
            'hostname' => 'gpu-test-01',
            'gpu_model' => 'NVIDIA H100 SXM5',
            'gpu_count' => 8,
            'vram_per_gpu_gb' => 80,
            'status' => 'available',
        ])->assertRedirect(route('dashboard.gpu-nodes.index'));

        $node = GpuNode::where('hostname', 'gpu-test-01')->firstOrFail();
        $this->assertEquals(640, $node->total_vram_gb);

        // Engineer submits workload request
        $this->actingAs($this->engineer)->post('/dashboard/workloads', [
            'project_name' => 'Lifecycle Fine-Tune',
            'description' => 'Testing complete approval to release lifecycle.',
            'compute_pool_id' => $pool->id,
            'requested_gpus' => 4,
            'estimated_hours' => 12,
            'priority' => 'high',
        ])->assertRedirect();

        $workload = WorkloadRequest::where('project_name', 'Lifecycle Fine-Tune')->firstOrFail();
        $this->assertEquals('pending', $workload->status);

        // Manager approves workload
        $this->actingAs($this->manager)->post(route('dashboard.workloads.approve', $workload))->assertRedirect();
        $this->assertEquals('approved', $workload->fresh()->status);

        // Manager allocates 4 GPUs from node (assigned, not started immediately)
        $this->actingAs($this->manager)->post('/dashboard/allocations', [
            'workload_request_id' => $workload->id,
            'gpu_node_id' => $node->id,
            'allocated_gpus' => 4,
            'start_immediately' => 0,
        ])->assertRedirect(route('dashboard.allocations.index'));

        $alloc = Allocation::where('workload_request_id', $workload->id)->firstOrFail();
        $this->assertEquals(4, $node->fresh()->allocated_gpus);

        // Start -> Complete -> Release
        $this->actingAs($this->manager)->post(route('dashboard.allocations.start', $alloc))->assertRedirect();
        $this->assertEquals('running', $alloc->fresh()->status);

        $this->actingAs($this->manager)->post(route('dashboard.allocations.complete', $alloc))->assertRedirect();
        $this->assertEquals('completed', $alloc->fresh()->status);
        $this->assertEquals(0, $node->fresh()->allocated_gpus);

        $this->actingAs($this->manager)->post(route('dashboard.allocations.release', $alloc), [
            'release_notes' => 'Released cleanly after QA.',
        ])->assertRedirect();
        $this->assertEquals('released', $alloc->fresh()->status);
        $this->assertEquals('available', $node->fresh()->status);
        $this->assertEquals('completed', $workload->fresh()->status);
    }

    public function test_rbac_blocks_unauthorized_actions(): void
    {
        $pool = ComputePool::create([
            'name' => 'RBAC-Pool',
            'code' => 'POOL-RBAC',
            'cluster_name' => 'c1',
            'environment' => 'staging',
            'department' => 'QA',
            'region' => 'Colombo',
            'capacity_limit' => 8,
            'status' => 'active',
        ]);

        $wl = WorkloadRequest::create([
            'request_code' => 'WL-RBAC-001',
            'project_name' => 'RBAC Workload',
            'description' => 'RBAC enforcement verification request.',
            'compute_pool_id' => $pool->id,
            'owner_id' => $this->engineer->id,
            'requested_gpus' => 2,
            'estimated_hours' => 4,
            'priority' => 'low',
            'status' => 'pending',
        ]);

        // Engineer cannot create GPU nodes, approve workloads, or access user admin
        $this->actingAs($this->engineer)->get('/dashboard/gpu-nodes/create')->assertStatus(403);
        $this->actingAs($this->engineer)->post(route('dashboard.workloads.approve', $wl))->assertStatus(403);
        $this->actingAs($this->engineer)->get('/dashboard/users')->assertStatus(403);
        $this->actingAs($this->engineer)->get('/dashboard/users/create')->assertStatus(403);

        // Manager cannot create users
        $this->actingAs($this->manager)->get('/dashboard/users')->assertStatus(200);
        $this->actingAs($this->manager)->get('/dashboard/users/create')->assertStatus(403);
    }

    public function test_csv_report_export_streams_csv(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/dashboard/reports/export?type=capacity');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
    }
}
