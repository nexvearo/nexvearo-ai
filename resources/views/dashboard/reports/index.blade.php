@extends('layouts.dashboard')

@section('title', 'Utilization Reports')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Utilization &amp; Capacity Reports</h1>
        <p class="text-sm text-[var(--vx-muted)]">Registered vs. allocated capacity summaries with CSV exports (BA 3.4)</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('dashboard.reports.export', ['type' => 'capacity']) }}" class="vx-btn vx-btn-sm vx-btn-label-primary">↓ Capacity CSV</a>
        <a href="{{ route('dashboard.reports.export', ['type' => 'allocations']) }}" class="vx-btn vx-btn-sm vx-btn-label-success">↓ Allocations CSV</a>
        <a href="{{ route('dashboard.reports.export', ['type' => 'workloads']) }}" class="vx-btn vx-btn-sm vx-btn-label-info">↓ Workloads CSV</a>
    </div>
</div>

<!-- Summary Strip -->
<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Registered GPUs</p>
        <p class="text-2xl font-semibold mt-1">{{ $totals['total_gpus'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Allocated GPUs</p>
        <p class="text-2xl font-semibold mt-1 text-[#7367f0]">{{ $totals['allocated_gpus'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Fleet VRAM</p>
        <p class="text-2xl font-semibold mt-1 text-[#00bad1]">{{ $totals['total_vram_tb'] }} TB</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Total Allocations Logged</p>
        <p class="text-2xl font-semibold mt-1 text-[#28c76f]">{{ $totals['total_allocations'] }}</p>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-12 gap-5">
    <div class="col-span-12 xl:col-span-7">
        <div class="vx-card p-6 h-full">
            <h2 class="text-lg font-semibold mb-1">Pool Utilization Comparison</h2>
            <p class="text-xs text-[var(--vx-muted)] mb-4">Allocated vs. available GPUs per compute pool</p>
            <div data-vx-chart="pool-bar" data-chart-payload='@json($poolChartData)'></div>
        </div>
    </div>
    <div class="col-span-12 xl:col-span-5">
        <div class="vx-card p-6 h-full">
            <h2 class="text-lg font-semibold mb-1">Workload Status Distribution</h2>
            <p class="text-xs text-[var(--vx-muted)] mb-4">Requests grouped by lifecycle state</p>
            <div data-vx-chart="workload-bar" data-chart-payload='@json($workloadChartData)'></div>
        </div>
    </div>
</div>

<!-- Hardware Model Breakdown Table -->
<div class="vx-card overflow-hidden">
    <div class="px-6 py-4">
        <h2 class="text-lg font-semibold">GPU Hardware Model Breakdown</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="vx-table">
            <thead>
                <tr>
                    <th>GPU Model</th>
                    <th>Nodes</th>
                    <th>Total GPUs</th>
                    <th>Allocated</th>
                    <th>Available</th>
                    <th>Total VRAM</th>
                    <th>Utilization</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($modelSummary as $row)
                    <tr>
                        <td class="font-semibold text-[var(--vx-heading)]">{{ $row['model'] }}</td>
                        <td>{{ $row['nodes'] }}</td>
                        <td class="font-mono">{{ $row['total_gpus'] }}</td>
                        <td class="font-mono text-[#7367f0] font-semibold">{{ $row['allocated_gpus'] }}</td>
                        <td class="font-mono text-[#28c76f]">{{ $row['available_gpus'] }}</td>
                        <td class="font-mono">{{ $row['vram_gb'] }} GB</td>
                        <td class="min-w-[140px]">
                            <div class="flex justify-between text-xs mb-1">
                                <span>{{ $row['utilization'] }}%</span>
                            </div>
                            <div class="vx-progress"><span class="bg-[#7367f0]" style="width: {{ $row['utilization'] }}%"></span></div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Completed / Released Allocations -->
<div class="vx-card overflow-hidden">
    <div class="px-6 py-4">
        <h2 class="text-lg font-semibold">Recent Completed &amp; Released Allocations</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="vx-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Workload</th>
                    <th>Node / Pool</th>
                    <th>GPUs</th>
                    <th>Duration</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentReleases as $rel)
                    <tr>
                        <td class="font-mono font-semibold">{{ $rel->allocation_code }}</td>
                        <td>{{ $rel->workloadRequest?->project_name }}</td>
                        <td class="font-mono text-xs">{{ $rel->gpuNode?->hostname }} · {{ $rel->computePool?->name }}</td>
                        <td class="font-mono">{{ $rel->allocated_gpus }}</td>
                        <td class="font-mono text-xs">{{ $rel->durationHours() !== null ? $rel->durationHours() . 'h' : '—' }}</td>
                        <td><span class="vx-badge {{ $rel->status === 'released' ? 'vx-badge-info' : 'vx-badge-secondary' }}">{{ ucfirst($rel->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-6 text-[var(--vx-muted)]">No completed or released allocations yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
