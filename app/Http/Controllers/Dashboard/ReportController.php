<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\ComputePool;
use App\Models\GpuNode;
use App\Models\WorkloadRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $pools = ComputePool::with('gpuNodes')->orderBy('name')->get();
        $nodes = GpuNode::all();

        $modelSummary = $nodes->groupBy('gpu_model')->map(function ($group, $model) {
            $total = (int) $group->sum('gpu_count');
            $allocated = (int) $group->sum('allocated_gpus');
            $vram = (int) $group->sum('total_vram_gb');

            return [
                'model' => $model,
                'nodes' => $group->count(),
                'total_gpus' => $total,
                'allocated_gpus' => $allocated,
                'available_gpus' => max(0, $total - $allocated),
                'vram_gb' => $vram,
                'utilization' => $total > 0 ? (int) round(($allocated / $total) * 100) : 0,
            ];
        })->values();

        $workloadByStatus = WorkloadRequest::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $recentReleases = Allocation::with(['workloadRequest', 'gpuNode', 'computePool'])
            ->whereIn('status', ['completed', 'released'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('dashboard.reports.index', [
            'pools' => $pools,
            'modelSummary' => $modelSummary,
            'poolChartData' => [
                'labels' => $pools->pluck('name')->values()->all(),
                'allocated' => $pools->map(fn ($p) => $p->allocatedGpus())->values()->all(),
                'available' => $pools->map(fn ($p) => $p->availableGpus())->values()->all(),
            ],
            'workloadChartData' => [
                'labels' => array_map('ucfirst', array_keys($workloadByStatus)),
                'series' => array_values($workloadByStatus),
            ],
            'recentReleases' => $recentReleases,
            'totals' => [
                'total_gpus' => (int) $nodes->sum('gpu_count'),
                'allocated_gpus' => (int) $nodes->sum('allocated_gpus'),
                'total_vram_tb' => round($nodes->sum('total_vram_gb') / 1024, 1),
                'total_allocations' => Allocation::count(),
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $type = $request->input('type', 'capacity');
        $filename = "nexvearo-{$type}-report-" . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');

            if ($type === 'allocations') {
                fputcsv($out, ['Allocation Code', 'Workload Code', 'Project', 'Pool', 'Node', 'GPUs', 'Status', 'Assigned At', 'Completed At', 'Released At']);
                Allocation::with(['workloadRequest', 'gpuNode', 'computePool'])->orderByDesc('assigned_at')->each(function (Allocation $a) use ($out) {
                    fputcsv($out, [
                        $a->allocation_code,
                        $a->workloadRequest?->request_code,
                        $a->workloadRequest?->project_name,
                        $a->computePool?->name,
                        $a->gpuNode?->hostname,
                        $a->allocated_gpus,
                        $a->status,
                        $a->assigned_at?->toDateTimeString(),
                        $a->completed_at?->toDateTimeString(),
                        $a->released_at?->toDateTimeString(),
                    ]);
                });
            } elseif ($type === 'workloads') {
                fputcsv($out, ['Request Code', 'Project Name', 'Pool', 'Owner', 'Priority', 'Requested GPUs', 'Est Hours', 'Status', 'Created At']);
                WorkloadRequest::with(['computePool', 'owner'])->orderByDesc('created_at')->each(function (WorkloadRequest $w) use ($out) {
                    fputcsv($out, [
                        $w->request_code,
                        $w->project_name,
                        $w->computePool?->name,
                        $w->owner?->name,
                        $w->priority,
                        $w->requested_gpus,
                        $w->estimated_hours,
                        $w->status,
                        $w->created_at?->toDateTimeString(),
                    ]);
                });
            } else {
                fputcsv($out, ['Compute Pool', 'Code', 'Environment', 'Region', 'Total GPUs', 'Allocated GPUs', 'Available GPUs', 'Utilization %', 'Total VRAM (GB)']);
                ComputePool::with('gpuNodes')->orderBy('name')->each(function (ComputePool $p) use ($out) {
                    fputcsv($out, [
                        $p->name,
                        $p->code,
                        $p->environment,
                        $p->region,
                        $p->totalGpus(),
                        $p->allocatedGpus(),
                        $p->availableGpus(),
                        $p->utilizationPercent(),
                        $p->totalVramGb(),
                    ]);
                });
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
