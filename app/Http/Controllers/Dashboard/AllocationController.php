<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\ComputePool;
use App\Models\GpuNode;
use App\Models\WorkloadRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AllocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Allocation::with(['workloadRequest.owner', 'gpuNode', 'computePool', 'assignedBy']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($poolId = $request->input('pool_id')) {
            $query->where('compute_pool_id', $poolId);
        }

        $allocations = $query->latest('assigned_at')->paginate(12)->withQueryString();

        return view('dashboard.allocations.index', [
            'allocations' => $allocations,
            'pools' => ComputePool::orderBy('name')->get(),
            'stats' => [
                'active' => Allocation::whereIn('status', ['assigned', 'running'])->count(),
                'running_gpus' => (int) Allocation::where('status', 'running')->sum('allocated_gpus'),
                'completed' => Allocation::where('status', 'completed')->count(),
                'released' => Allocation::where('status', 'released')->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $workloads = WorkloadRequest::with('computePool')
            ->whereIn('status', ['approved', 'scheduled', 'running'])
            ->orderBy('priority')
            ->orderByDesc('created_at')
            ->get();

        $nodes = GpuNode::with('computePool')
            ->where('status', '!=', 'maintenance')
            ->orderBy('hostname')
            ->get()
            ->filter(fn (GpuNode $n) => $n->availableGpus() > 0)
            ->values();

        return view('dashboard.allocations.create', [
            'workloads' => $workloads,
            'nodes' => $nodes,
            'selectedWorkloadId' => $request->input('workload_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'workload_request_id' => ['required', 'exists:workload_requests,id'],
            'gpu_node_id' => ['required', 'exists:gpu_nodes,id'],
            'allocated_gpus' => ['required', 'integer', 'min:1', 'max:64'],
            'start_immediately' => ['nullable', 'boolean'],
        ]);

        try {
            $allocation = DB::transaction(function () use ($validated, $request) {
                $node = GpuNode::lockForUpdate()->findOrFail($validated['gpu_node_id']);
                $workload = WorkloadRequest::findOrFail($validated['workload_request_id']);

                if ($node->status === 'maintenance') {
                    throw new \RuntimeException("Node {$node->hostname} is in maintenance mode.");
                }

                $available = $node->availableGpus();
                if ((int) $validated['allocated_gpus'] > $available) {
                    throw new \RuntimeException("Only {$available} GPU(s) available on {$node->hostname}. Requested {$validated['allocated_gpus']}.");
                }

                $nextId = ((int) Allocation::max('id')) + 1;
                $startNow = !empty($validated['start_immediately']);

                $allocation = Allocation::create([
                    'allocation_code' => sprintf('AL-%s-%03d', date('Y'), $nextId),
                    'workload_request_id' => $workload->id,
                    'gpu_node_id' => $node->id,
                    'compute_pool_id' => $node->compute_pool_id,
                    'assigned_by_id' => $request->user()->id,
                    'allocated_gpus' => (int) $validated['allocated_gpus'],
                    'status' => $startNow ? 'running' : 'assigned',
                    'assigned_at' => now(),
                    'started_at' => $startNow ? now() : null,
                ]);

                $node->syncAllocationState();

                $workload->update([
                    'status' => $startNow ? 'running' : 'scheduled',
                ]);

                ActivityLogger::log(
                    'allocation.created',
                    "Assigned {$allocation->allocated_gpus} GPU(s) on {$node->hostname} to {$workload->request_code} ({$allocation->allocation_code}).",
                    $allocation
                );

                return $allocation;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('dashboard.allocations.index')->with('status', "Allocation {$allocation->allocation_code} recorded successfully.");
    }

    public function start(Allocation $allocation): RedirectResponse
    {
        if ($allocation->status !== 'assigned') {
            return back()->with('error', 'Only assigned allocations can be started.');
        }

        $allocation->update([
            'status' => 'running',
            'started_at' => now(),
        ]);

        $allocation->workloadRequest()->update(['status' => 'running']);
        $allocation->gpuNode->syncAllocationState();

        ActivityLogger::log('allocation.started', "Started execution of {$allocation->allocation_code} on {$allocation->gpuNode->hostname}.", $allocation);

        return back()->with('status', "Allocation {$allocation->allocation_code} is now running.");
    }

    public function complete(Allocation $allocation): RedirectResponse
    {
        if (!in_array($allocation->status, ['assigned', 'running'], true)) {
            return back()->with('error', 'This allocation cannot be marked completed.');
        }

        $allocation->update([
            'status' => 'completed',
            'completed_at' => now(),
            'started_at' => $allocation->started_at ?? now(),
        ]);

        $allocation->gpuNode->syncAllocationState();

        $workload = $allocation->workloadRequest;
        if (!$workload->allocations()->whereIn('status', ['assigned', 'running'])->exists()) {
            $workload->update(['status' => 'completed']);
        }

        ActivityLogger::log('allocation.completed', "Completed {$allocation->allocation_code} on {$allocation->gpuNode->hostname}.", $allocation);

        return back()->with('status', "Allocation {$allocation->allocation_code} marked completed and GPUs freed.");
    }

    public function release(Request $request, Allocation $allocation): RedirectResponse
    {
        $validated = $request->validate([
            'release_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $allocation->update([
            'status' => 'released',
            'completed_at' => $allocation->completed_at ?? now(),
            'released_at' => now(),
            'release_notes' => $validated['release_notes'] ?: 'Released back into compute pool.',
        ]);

        $allocation->gpuNode->syncAllocationState();

        $workload = $allocation->workloadRequest;
        if (!$workload->allocations()->whereIn('status', ['assigned', 'running'])->exists() && $workload->status !== 'completed') {
            $workload->update(['status' => 'completed']);
        }

        ActivityLogger::log('allocation.released', "Released {$allocation->allocation_code} ({$allocation->allocated_gpus} GPU) from {$allocation->gpuNode->hostname}.", $allocation);

        return back()->with('status', "Allocation {$allocation->allocation_code} released back to pool.");
    }
}
