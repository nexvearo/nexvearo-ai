<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Allocation;
use App\Models\ComputePool;
use App\Models\ContactInquiry;
use App\Models\GpuNode;
use App\Models\WorkloadRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pools = ComputePool::with('gpuNodes')->orderBy('name')->get();
        $nodes = GpuNode::all();

        $totalGpus = (int) $nodes->sum('gpu_count');
        $allocatedGpus = (int) $nodes->sum('allocated_gpus');
        $maintenanceGpus = (int) $nodes->where('status', 'maintenance')->sum('gpu_count');
        $availableGpus = (int) $nodes
            ->where('status', '!=', 'maintenance')
            ->sum(fn (GpuNode $n) => max(0, $n->gpu_count - $n->allocated_gpus));
        $totalVramTb = round($nodes->sum('total_vram_gb') / 1024, 1);
        $utilizationPercent = $totalGpus > 0 ? (int) round(($allocatedGpus / $totalGpus) * 100) : 0;

        $workloadCounts = [
            'total' => WorkloadRequest::count(),
            'pending' => WorkloadRequest::where('status', 'pending')->count(),
            'approved' => WorkloadRequest::where('status', 'approved')->count(),
            'active' => WorkloadRequest::whereIn('status', ['scheduled', 'running'])->count(),
            'completed' => WorkloadRequest::where('status', 'completed')->count(),
        ];

        $modelBreakdown = $nodes
            ->groupBy('gpu_model')
            ->map(fn ($group) => (int) $group->sum('gpu_count'))
            ->sortDesc();

        $poolChartData = [
            'labels' => $pools->pluck('name')->values()->all(),
            'allocated' => $pools->map(fn (ComputePool $p) => $p->allocatedGpus())->values()->all(),
            'available' => $pools->map(fn (ComputePool $p) => $p->availableGpus())->values()->all(),
        ];

        $modelChartData = [
            'labels' => $modelBreakdown->keys()->values()->all(),
            'series' => $modelBreakdown->values()->all(),
        ];

        $recentWorkloads = WorkloadRequest::with(['computePool', 'owner'])
            ->latest()
            ->take(6)
            ->get();

        $activeAllocations = Allocation::with(['workloadRequest', 'gpuNode', 'computePool'])
            ->whereIn('status', ['assigned', 'running'])
            ->latest('assigned_at')
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::with('user')
            ->latest('created_at')
            ->take(6)
            ->get();

        return view('dashboard.index', [
            'totalGpus' => $totalGpus,
            'allocatedGpus' => $allocatedGpus,
            'availableGpus' => $availableGpus,
            'maintenanceGpus' => $maintenanceGpus,
            'totalVramTb' => $totalVramTb,
            'utilizationPercent' => $utilizationPercent,
            'poolCount' => $pools->count(),
            'nodeCount' => $nodes->count(),
            'workloadCounts' => $workloadCounts,
            'newInquiriesCount' => ContactInquiry::where('status', 'new')->count(),
            'pools' => $pools,
            'poolChartData' => $poolChartData,
            'modelChartData' => $modelChartData,
            'recentWorkloads' => $recentWorkloads,
            'activeAllocations' => $activeAllocations,
            'recentLogs' => $recentLogs,
        ]);
    }
}
