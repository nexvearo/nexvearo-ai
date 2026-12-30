<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Allocation;
use App\Models\ComputePool;
use App\Models\ContactInquiry;
use App\Models\GpuNode;
use App\Models\User;
use App\Models\WorkloadRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (Admin, Cloud Manager, 2 AI Engineers)
        $admin = User::updateOrCreate(
            ['email' => 'admin@nexvearo.com'],
            [
                'name' => 'Yathurshan Nirojan',
                'password' => Hash::make('Nexvearo@2026'),
                'role' => 'admin',
                'department' => 'Executive & Infrastructure',
                'job_title' => 'Founder & Infrastructure Admin',
                'is_active' => true,
            ]
        );

        $manager = User::updateOrCreate(
            ['email' => 'manager@nexvearo.com'],
            [
                'name' => 'Kavindi Perera',
                'password' => Hash::make('Nexvearo@2026'),
                'role' => 'manager',
                'department' => 'Cloud Operations',
                'job_title' => 'Cloud Operations Manager',
                'is_active' => true,
            ]
        );

        $engineer = User::updateOrCreate(
            ['email' => 'engineer@nexvearo.com'],
            [
                'name' => 'Roshan Silva',
                'password' => Hash::make('Nexvearo@2026'),
                'role' => 'engineer',
                'department' => 'Foundation Models',
                'job_title' => 'Senior AI Infrastructure Engineer',
                'is_active' => true,
            ]
        );

        $maya = User::updateOrCreate(
            ['email' => 'maya@nexvearo.com'],
            [
                'name' => 'Maya Fernando',
                'password' => Hash::make('Nexvearo@2026'),
                'role' => 'engineer',
                'department' => 'Vision R&D',
                'job_title' => 'ML Platform Engineer',
                'is_active' => true,
            ]
        );

        // 2. Seed Compute Pools
        $poolTrain = ComputePool::updateOrCreate(
            ['code' => 'POOL-TRN-01'],
            [
                'name' => 'Training-Prod',
                'cluster_name' => 'nv-us-west-cluster-01',
                'environment' => 'production',
                'department' => 'Foundation Models',
                'region' => 'San Francisco, USA',
                'capacity_limit' => 24,
                'manager_id' => $admin->id,
                'status' => 'active',
                'description' => 'High-bandwidth NVLink GPU pool dedicated to large-scale LLM training and fine-tuning.',
            ]
        );

        $poolInfer = ComputePool::updateOrCreate(
            ['code' => 'POOL-INF-02'],
            [
                'name' => 'Inference-US',
                'cluster_name' => 'nv-us-west-cluster-02',
                'environment' => 'production',
                'department' => 'AI Platform APIs',
                'region' => 'San Francisco, USA',
                'capacity_limit' => 16,
                'manager_id' => $manager->id,
                'status' => 'active',
                'description' => 'Production inference pool serving model endpoints and evaluation microservices.',
            ]
        );

        $poolRes = ComputePool::updateOrCreate(
            ['code' => 'POOL-RES-03'],
            [
                'name' => 'Research-SL',
                'cluster_name' => 'nv-lk-cmb-cluster-01',
                'environment' => 'research',
                'department' => 'Vision R&D',
                'region' => 'Colombo 04, Sri Lanka',
                'capacity_limit' => 16,
                'manager_id' => $manager->id,
                'status' => 'active',
                'description' => 'Shared research pool supporting computer vision experiments and multimodal benchmarks.',
            ]
        );

        $poolStage = ComputePool::updateOrCreate(
            ['code' => 'POOL-STG-04'],
            [
                'name' => 'Staging-Eval',
                'cluster_name' => 'nv-lk-cmb-cluster-02',
                'environment' => 'staging',
                'department' => 'QA & Benchmarks',
                'region' => 'Colombo 04, Sri Lanka',
                'capacity_limit' => 12,
                'manager_id' => $manager->id,
                'status' => 'active',
                'description' => 'Pre-production QA pool for load testing, model validation, and upgrade rehearsals.',
            ]
        );

        // 3. Seed GPU Nodes (56 total GPUs across 8 nodes)
        $nodes = [
            [$poolTrain, 'gpu-us-h100-01', 'NVIDIA H100 SXM5', 8, 80, 'NVLink 900 GB/s', 'SFO-DC1 Rack A1', 'available', 'Primary flagship training node.'],
            [$poolTrain, 'gpu-us-h100-02', 'NVIDIA H100 SXM5', 8, 80, 'NVLink 900 GB/s', 'SFO-DC1 Rack A2', 'available', 'Paired with node 01 for multi-node jobs.'],
            [$poolInfer, 'gpu-us-a100-03', 'NVIDIA A100 80GB', 8, 80, 'NVSwitch 600 GB/s', 'SFO-DC2 Rack B1', 'available', 'Inference serving cluster host.'],
            [$poolInfer, 'gpu-us-a100-04', 'NVIDIA A100 80GB', 8, 80, 'PCIe Gen4 x16', 'SFO-DC2 Rack B2', 'available', 'Low-latency batch embedding host.'],
            [$poolRes, 'gpu-lk-l40s-01', 'NVIDIA L40S 48GB', 8, 48, 'PCIe Gen4 x16', 'CMB-DC1 Rack C1', 'available', 'Vision & synthetic rendering workloads.'],
            [$poolRes, 'gpu-lk-l40s-02', 'NVIDIA L40S 48GB', 4, 48, 'PCIe Gen4 x16', 'CMB-DC1 Rack C2', 'available', 'R&D prototyping node.'],
            [$poolStage, 'gpu-lk-a100-03', 'NVIDIA A100 80GB', 8, 80, 'PCIe Gen4 x16', 'CMB-DC2 Rack D1', 'available', 'Evaluation & regression test node.'],
            [$poolStage, 'gpu-us-l40s-05', 'NVIDIA L40S 48GB', 4, 48, 'PCIe Gen4 x16', 'SFO-DC2 Rack D4', 'maintenance', 'Scheduled firmware & driver inspection.'],
        ];

        $nodeMap = [];
        foreach ($nodes as [$pool, $hostname, $model, $count, $vram, $interconnect, $dc, $status, $notes]) {
            $nodeMap[$hostname] = GpuNode::updateOrCreate(
                ['hostname' => $hostname],
                [
                    'compute_pool_id' => $pool->id,
                    'gpu_model' => $model,
                    'gpu_count' => $count,
                    'vram_per_gpu_gb' => $vram,
                    'total_vram_gb' => $count * $vram,
                    'interconnect' => $interconnect,
                    'datacenter' => $dc,
                    'status' => $status,
                    'notes' => $notes,
                ]
            );
        }

        // 4. Seed Workload Requests
        $wl1 = WorkloadRequest::updateOrCreate(
            ['request_code' => 'WL-2026-001'],
            [
                'project_name' => 'Enterprise LLM Pretrain v2.4',
                'description' => 'Distributed foundation model pretraining run requiring full H100 SXM5 node capacity.',
                'compute_pool_id' => $poolTrain->id,
                'owner_id' => $engineer->id,
                'reviewer_id' => $admin->id,
                'gpu_model_preference' => 'NVIDIA H100 SXM5',
                'requested_gpus' => 8,
                'estimated_hours' => 96,
                'priority' => 'critical',
                'status' => 'running',
                'target_start_at' => now()->subDays(2),
                'reviewed_at' => now()->subDays(3),
                'review_notes' => 'Approved for flagship Training-Prod window.',
            ]
        );

        $wl2 = WorkloadRequest::updateOrCreate(
            ['request_code' => 'WL-2026-002'],
            [
                'project_name' => 'RAG Production Inference Pool',
                'description' => 'Sustained inference endpoint capacity for customer-facing retrieval pipeline.',
                'compute_pool_id' => $poolInfer->id,
                'owner_id' => $manager->id,
                'reviewer_id' => $admin->id,
                'gpu_model_preference' => 'NVIDIA A100 80GB',
                'requested_gpus' => 6,
                'estimated_hours' => 168,
                'priority' => 'high',
                'status' => 'running',
                'target_start_at' => now()->subDays(4),
                'reviewed_at' => now()->subDays(4),
                'review_notes' => 'Production SLA priority approved.',
            ]
        );

        $wl3 = WorkloadRequest::updateOrCreate(
            ['request_code' => 'WL-2026-003'],
            [
                'project_name' => 'Multimodal Vision Fine-Tune',
                'description' => 'Fine-tuning object segmentation checkpoint on updated industrial inspection dataset.',
                'compute_pool_id' => $poolRes->id,
                'owner_id' => $maya->id,
                'reviewer_id' => $manager->id,
                'gpu_model_preference' => 'NVIDIA L40S 48GB',
                'requested_gpus' => 4,
                'estimated_hours' => 36,
                'priority' => 'medium',
                'status' => 'scheduled',
                'target_start_at' => now()->addHours(4),
                'reviewed_at' => now()->subHours(6),
                'review_notes' => 'Assigned to Colombo R&D rack C1.',
            ]
        );

        $wl4 = WorkloadRequest::updateOrCreate(
            ['request_code' => 'WL-2026-004'],
            [
                'project_name' => 'Domain Adapter LoRA Sweep',
                'description' => 'Hyperparameter sweep across 4 LoRA ranks on financial summarization benchmarks.',
                'compute_pool_id' => $poolTrain->id,
                'owner_id' => $engineer->id,
                'reviewer_id' => $manager->id,
                'gpu_model_preference' => 'NVIDIA H100 SXM5',
                'requested_gpus' => 4,
                'estimated_hours' => 18,
                'priority' => 'high',
                'status' => 'approved',
                'target_start_at' => now()->addDay(),
                'reviewed_at' => now()->subHours(2),
                'review_notes' => 'Ready for node assignment on gpu-us-h100-02.',
            ]
        );

        $wl5 = WorkloadRequest::updateOrCreate(
            ['request_code' => 'WL-2026-005'],
            [
                'project_name' => 'Nightly Batch Document Embeddings',
                'description' => 'Vectorizing 1.4M archived engineering specifications into search index.',
                'compute_pool_id' => $poolInfer->id,
                'owner_id' => $maya->id,
                'gpu_model_preference' => 'NVIDIA A100 80GB',
                'requested_gpus' => 4,
                'estimated_hours' => 8,
                'priority' => 'medium',
                'status' => 'pending',
                'target_start_at' => now()->addDays(2),
            ]
        );

        $wl6 = WorkloadRequest::updateOrCreate(
            ['request_code' => 'WL-2026-006'],
            [
                'project_name' => 'Speech Diarization Model QA',
                'description' => 'Latency and accuracy regression suite for Q1 release candidate.',
                'compute_pool_id' => $poolStage->id,
                'owner_id' => $engineer->id,
                'gpu_model_preference' => 'NVIDIA A100 80GB',
                'requested_gpus' => 4,
                'estimated_hours' => 12,
                'priority' => 'low',
                'status' => 'pending',
                'target_start_at' => now()->addDays(3),
            ]
        );

        $wl7 = WorkloadRequest::updateOrCreate(
            ['request_code' => 'WL-2026-007'],
            [
                'project_name' => 'Synthetic Defect Dataset Gen',
                'description' => 'Completed diffusion rendering batch for training vision classifier.',
                'compute_pool_id' => $poolRes->id,
                'owner_id' => $maya->id,
                'reviewer_id' => $manager->id,
                'gpu_model_preference' => 'NVIDIA L40S 48GB',
                'requested_gpus' => 4,
                'estimated_hours' => 24,
                'priority' => 'medium',
                'status' => 'completed',
                'target_start_at' => now()->subDays(7),
                'reviewed_at' => now()->subDays(8),
                'review_notes' => 'Completed on schedule and released cleanly.',
            ]
        );

        $wl8 = WorkloadRequest::updateOrCreate(
            ['request_code' => 'WL-2026-008'],
            [
                'project_name' => 'Ad-Hoc Unbounded Notebook Run',
                'description' => 'Open-ended exploration request lacking defined VRAM budget and completion window.',
                'compute_pool_id' => $poolTrain->id,
                'owner_id' => $engineer->id,
                'reviewer_id' => $admin->id,
                'gpu_model_preference' => 'NVIDIA H100 SXM5',
                'requested_gpus' => 8,
                'estimated_hours' => 240,
                'priority' => 'low',
                'status' => 'rejected',
                'reviewed_at' => now()->subDays(5),
                'review_notes' => 'Please resubmit in Research-SL pool with bounded runtime estimate.',
            ]
        );

        // 5. Seed Allocations
        $allocs = [
            ['AL-2026-001', $wl1, $nodeMap['gpu-us-h100-01'], $poolTrain, $admin, 8, 'running', now()->subDays(2), now()->subDays(2), null, null, null],
            ['AL-2026-002', $wl2, $nodeMap['gpu-us-a100-03'], $poolInfer, $manager, 6, 'running', now()->subDays(4), now()->subDays(4), null, null, null],
            ['AL-2026-003', $wl3, $nodeMap['gpu-lk-l40s-01'], $poolRes, $manager, 4, 'assigned', now()->subHours(5), null, null, null, null],
            ['AL-2026-004', $wl4, $nodeMap['gpu-us-h100-02'], $poolTrain, $admin, 4, 'running', now()->subHours(18), now()->subHours(16), null, null, null],
            ['AL-2026-005', $wl7, $nodeMap['gpu-lk-l40s-02'], $poolRes, $manager, 4, 'released', now()->subDays(7), now()->subDays(7), now()->subDays(6), now()->subDays(6), 'All 4 L40S cards released back to Research-SL pool.'],
            ['AL-2026-006', $wl7, $nodeMap['gpu-lk-a100-03'], $poolStage, $manager, 4, 'completed', now()->subDays(5), now()->subDays(5), now()->subDays(4), null, null],
        ];

        foreach ($allocs as [$code, $wl, $node, $pool, $by, $gpus, $status, $assignedAt, $startedAt, $completedAt, $releasedAt, $notes]) {
            Allocation::updateOrCreate(
                ['allocation_code' => $code],
                [
                    'workload_request_id' => $wl->id,
                    'gpu_node_id' => $node->id,
                    'compute_pool_id' => $pool->id,
                    'assigned_by_id' => $by->id,
                    'allocated_gpus' => $gpus,
                    'status' => $status,
                    'assigned_at' => $assignedAt,
                    'started_at' => $startedAt,
                    'completed_at' => $completedAt,
                    'released_at' => $releasedAt,
                    'release_notes' => $notes,
                ]
            );
        }

        // Sync every GPU node's allocated_gpus & status from live allocations
        foreach ($nodeMap as $node) {
            $node->syncAllocationState();
        }

        // 6. Seed Contact Inquiries idempotently
        ContactInquiry::firstOrCreate(
            ['work_email' => 'elena@stratoscompute.io'],
            [
                'full_name' => 'Elena Rostova',
                'company_name' => 'Stratos Compute Labs',
                'role_title' => 'VP Infrastructure',
                'gpu_fleet_size' => '65–256 GPUs',
                'inquiry_type' => 'enterprise',
                'preferred_office' => 'usa',
                'message' => 'Interested in Growth Pools and Enterprise governance across two US data centers.',
                'status' => 'qualified',
            ]
        );
        ContactInquiry::firstOrCreate(
            ['work_email' => 'nuwan@lankaai.lk'],
            [
                'full_name' => 'Nuwan Jayawardena',
                'company_name' => 'Lanka AI Research',
                'role_title' => 'ML Ops Lead',
                'gpu_fleet_size' => '17–64 GPUs',
                'inquiry_type' => 'demo',
                'preferred_office' => 'sl',
                'message' => 'Would love a walkthrough of workload approval workflows for our Colombo research lab.',
                'status' => 'new',
            ]
        );
        ContactInquiry::firstOrCreate(
            ['work_email' => 'mchen@vectorforge.ai'],
            [
                'full_name' => 'Marcus Chen',
                'company_name' => 'VectorForge AI',
                'role_title' => 'Platform Architect',
                'gpu_fleet_size' => '256+ GPUs',
                'inquiry_type' => 'showcase',
                'preferred_office' => 'usa',
                'message' => 'Requesting technical briefing on the proposed NVIDIA Run:ai, Triton, and Dynamo showcase.',
                'status' => 'contacted',
            ]
        );

        // 7. Seed Initial Activity Logs idempotently
        $seedLogs = [
            [$admin, 'system.seed', 'Initialized Nexvearo compute registry with 4 pools and 8 GPU nodes.', now()->subDays(8)],
            [$manager, 'pool.created', 'Configured Research-SL compute pool (POOL-RES-03) in Colombo 04.', now()->subDays(7)],
            [$maya, 'workload.created', 'Submitted WL-2026-007 (Synthetic Defect Dataset Gen) requesting 4 GPUs.', now()->subDays(7)],
            [$manager, 'allocation.released', 'Released AL-2026-005 (4× L40S) back to Research-SL pool.', now()->subDays(6)],
            [$admin, 'workload.rejected', 'Rejected WL-2026-008 — requested bounded runtime estimate.', now()->subDays(5)],
            [$admin, 'allocation.started', 'Started AL-2026-001 on gpu-us-h100-01 for Enterprise LLM Pretrain v2.4.', now()->subDays(2)],
            [$manager, 'allocation.started', 'Started AL-2026-002 (6× A100) for RAG Production Inference Pool.', now()->subDays(2)],
            [$manager, 'workload.approved', 'Approved WL-2026-004 (Domain Adapter LoRA Sweep).', now()->subHours(6)],
            [$maya, 'workload.created', 'Submitted WL-2026-005 (Nightly Batch Document Embeddings) awaiting review.', now()->subHours(3)],
            [$engineer, 'workload.created', 'Submitted WL-2026-006 (Speech Diarization Model QA) awaiting review.', now()->subHour()],
        ];

        foreach ($seedLogs as [$actor, $action, $desc, $at]) {
            ActivityLog::firstOrCreate(
                ['action' => $action, 'description' => $desc],
                [
                    'user_id' => $actor->id,
                    'subject_type' => 'System',
                    'ip_address' => '127.0.0.1',
                    'created_at' => $at,
                ]
            );
        }
    }
}
