@extends('layouts.dashboard')

@section('title', 'Analytics Dashboard')

@section('content')
<!-- Row 1: Vuexy Indigo Analytics Banner + 2 KPI Cards -->
<div class="grid grid-cols-12 gap-5">
    <!-- Indigo Cluster Analytics Carousel Banner (6 cols) -->
    <div class="col-span-12 xl:col-span-6">
        <div data-banner-carousel class="vx-analytics-banner relative h-full overflow-hidden p-6">
            <div class="absolute top-5 right-5 flex items-center gap-1.5 z-10">
                <button type="button" data-banner-dot aria-label="Slide 1" class="h-2 w-6 rounded-full bg-white transition-all cursor-pointer"></button>
                <button type="button" data-banner-dot aria-label="Slide 2" class="h-2 w-2 rounded-full bg-white/40 transition-all cursor-pointer"></button>
                <button type="button" data-banner-dot aria-label="Slide 3" class="h-2 w-2 rounded-full bg-white/40 transition-all cursor-pointer"></button>
            </div>

            <!-- Slide 1: GPU Capacity -->
            <div data-banner-slide class="grid grid-cols-12 items-center gap-4 h-full">
                <div class="col-span-12 sm:col-span-7 space-y-4">
                    <div>
                        <h2 class="text-xl font-semibold text-white">GPU Fleet Analytics</h2>
                        <p class="text-xs text-white/75 mt-0.5">Total {{ $utilizationPercent }}% Fleet Allocation Rate</p>
                    </div>
                    <p class="text-sm font-medium text-white/90">Capacity Breakdown</p>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="vx-banner-stat">{{ $totalGpus }}</span>
                            <span class="text-xs text-white/85">Registered</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="vx-banner-stat">{{ $allocatedGpus }}</span>
                            <span class="text-xs text-white/85">Allocated</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="vx-banner-stat">{{ $availableGpus }}</span>
                            <span class="text-xs text-white/85">Available</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="vx-banner-stat">{{ $totalVramTb }}T</span>
                            <span class="text-xs text-white/85">Total VRAM</span>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-5 flex justify-center">
                    <svg class="w-40 h-36 opacity-95" viewBox="0 0 180 150" fill="none" aria-hidden="true">
                        <ellipse cx="90" cy="75" rx="68" ry="52" fill="white" fill-opacity="0.1"/>
                        <rect x="40" y="34" width="100" height="24" rx="6" fill="white" fill-opacity="0.22" stroke="white" stroke-opacity="0.45"/>
                        <rect x="40" y="66" width="100" height="24" rx="6" fill="white" fill-opacity="0.18" stroke="white" stroke-opacity="0.45"/>
                        <rect x="40" y="98" width="100" height="24" rx="6" fill="white" fill-opacity="0.14" stroke="white" stroke-opacity="0.45"/>
                        <circle cx="56" cy="46" r="4" fill="#28c76f"/>
                        <circle cx="56" cy="78" r="4" fill="#83e7ee"/>
                        <circle cx="56" cy="110" r="4" fill="#ff9f43"/>
                        <rect x="70" y="42" width="54" height="8" rx="4" fill="white" fill-opacity="0.65"/>
                        <rect x="70" y="74" width="38" height="8" rx="4" fill="white" fill-opacity="0.5"/>
                        <rect x="70" y="106" width="46" height="8" rx="4" fill="white" fill-opacity="0.4"/>
                    </svg>
                </div>
            </div>

            <!-- Slide 2: Pools -->
            <div data-banner-slide class="hidden grid grid-cols-12 items-center gap-4 h-full">
                <div class="col-span-12 sm:col-span-8 space-y-4">
                    <div>
                        <h2 class="text-xl font-semibold text-white">Compute Pool Registry</h2>
                        <p class="text-xs text-white/75 mt-0.5">Organized across San Francisco &amp; Colombo 04</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div class="flex items-center gap-2.5">
                            <span class="vx-banner-stat">{{ $poolCount }}</span>
                            <span class="text-xs text-white/85">Active Pools</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="vx-banner-stat">{{ $nodeCount }}</span>
                            <span class="text-xs text-white/85">GPU Nodes</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="vx-banner-stat">{{ $maintenanceGpus }}</span>
                            <span class="text-xs text-white/85">Maintenance</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="vx-banner-stat">SQL</span>
                            <span class="text-xs text-white/85">Normalized</span>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-4 flex justify-center">
                    <div class="grid grid-cols-2 gap-2.5">
                        @foreach ($pools->take(4) as $p)
                            <div class="rounded-lg bg-white/15 p-3 text-center">
                                <p class="text-sm font-bold text-white">{{ $p->utilizationPercent() }}%</p>
                                <p class="text-[10px] text-white/75 truncate max-w-[66px]">{{ $p->code }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Slide 3: Workloads -->
            <div data-banner-slide class="hidden grid grid-cols-12 items-center gap-4 h-full">
                <div class="col-span-12 space-y-4">
                    <div>
                        <h2 class="text-xl font-semibold text-white">Workload Lifecycle Summary</h2>
                        <p class="text-xs text-white/75 mt-0.5">Approval queues and execution tracking</p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                        <div class="rounded-lg bg-white/15 p-3.5">
                            <p class="text-2xl font-bold text-white">{{ $workloadCounts['pending'] }}</p>
                            <p class="text-xs text-white/80 mt-0.5">Pending Review</p>
                        </div>
                        <div class="rounded-lg bg-white/15 p-3.5">
                            <p class="text-2xl font-bold text-white">{{ $workloadCounts['approved'] }}</p>
                            <p class="text-xs text-white/80 mt-0.5">Approved</p>
                        </div>
                        <div class="rounded-lg bg-white/15 p-3.5">
                            <p class="text-2xl font-bold text-white">{{ $workloadCounts['active'] }}</p>
                            <p class="text-xs text-white/80 mt-0.5">Active / Running</p>
                        </div>
                        <div class="rounded-lg bg-white/15 p-3.5">
                            <p class="text-2xl font-bold text-white">{{ $workloadCounts['completed'] }}</p>
                            <p class="text-xs text-white/80 mt-0.5">Completed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right KPI 1: Available Capacity Split (3 cols) -->
    <div class="col-span-12 sm:col-span-6 xl:col-span-3">
        <div class="vx-card h-full p-5 flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-[var(--vx-muted)]">Available Capacity</p>
                    <h3 class="text-3xl font-semibold mt-1">{{ $availableGpus }} <span class="text-sm font-normal text-[var(--vx-muted)]">GPUs</span></h3>
                </div>
                <span class="vx-badge vx-badge-success">{{ $totalGpus > 0 ? round(($availableGpus / $totalGpus) * 100) : 0 }}% Free</span>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <div>
                    <span class="vx-avatar-box size-8 bg-[var(--vx-primary-bg)] text-[var(--vx-primary-fg)] mb-2">
                        <svg class="size-4" viewBox="0 0 20 20" fill="none"><rect x="3" y="4" width="14" height="5" rx="1.2" stroke="currentColor" stroke-width="1.6"/><rect x="3" y="11" width="14" height="5" rx="1.2" stroke="currentColor" stroke-width="1.6"/></svg>
                    </span>
                    <p class="text-xs text-[var(--vx-muted)]">Allocated</p>
                    <p class="text-lg font-semibold text-[var(--vx-heading)]">{{ $allocatedGpus }} GPUs</p>
                </div>
                <div class="border-l border-[var(--vx-border)] pl-3">
                    <span class="vx-avatar-box size-8 bg-[var(--vx-warning-bg)] text-[var(--vx-warning-fg)] mb-2">
                        <svg class="size-4" viewBox="0 0 20 20" fill="none"><path d="M10 3v7l4 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.6"/></svg>
                    </span>
                    <p class="text-xs text-[var(--vx-muted)]">Maintenance</p>
                    <p class="text-lg font-semibold text-[var(--vx-heading)]">{{ $maintenanceGpus }} GPUs</p>
                </div>
            </div>

            <div class="vx-progress">
                <span class="bg-[#7367f0]" style="width: {{ $utilizationPercent }}%"></span>
            </div>
        </div>
    </div>

    <!-- Right KPI 2: Workload & Inquiries Summary (3 cols) -->
    <div class="col-span-12 sm:col-span-6 xl:col-span-3">
        <div class="vx-card h-full p-5 flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-[var(--vx-muted)]">Workload Requests</p>
                    <h3 class="text-3xl font-semibold mt-1">{{ $workloadCounts['total'] }}</h3>
                </div>
                <span class="vx-avatar-box size-10 bg-[var(--vx-info-bg)] text-[var(--vx-info-fg)]">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" stroke="currentColor" stroke-width="1.7"/><path d="M9 12h6M9 16h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </span>
            </div>

            <div class="space-y-2.5 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[var(--vx-body)]">Pending Approval</span>
                    <span class="vx-badge vx-badge-warning">{{ $workloadCounts['pending'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[var(--vx-body)]">Active / Running</span>
                    <span class="vx-badge vx-badge-primary">{{ $workloadCounts['active'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[var(--vx-body)]">New Web Inquiries</span>
                    <span class="vx-badge vx-badge-info">{{ $newInquiriesCount }}</span>
                </div>
            </div>

            <a href="{{ route('dashboard.workloads.create') }}" class="vx-btn vx-btn-label-primary w-full">+ New Workload Request</a>
        </div>
    </div>
</div>

<!-- Row 2: ApexCharts Compute Pool Bar + Fleet Utilization Radial Tracker -->
<div class="grid grid-cols-12 gap-5">
    <div class="col-span-12 xl:col-span-7">
        <div class="vx-card h-full p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-lg font-semibold">Compute Pool Capacity Allocation</h3>
                    <p class="text-xs text-[var(--vx-muted)]">Allocated vs. available GPUs per registered pool</p>
                </div>
                <a href="{{ route('dashboard.compute-pools.index') }}" class="vx-btn vx-btn-sm vx-btn-label-secondary">Manage Pools</a>
            </div>
            <div data-vx-chart="pool-bar" data-chart-payload='@json($poolChartData)'></div>
        </div>
    </div>

    <div class="col-span-12 xl:col-span-5">
        <div class="vx-card h-full p-5 sm:p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-1">
                <div>
                    <h3 class="text-lg font-semibold">Fleet Utilization Tracker</h3>
                    <p class="text-xs text-[var(--vx-muted)]">Live ratio from `gpu_nodes` allocations</p>
                </div>
                <a href="{{ route('dashboard.reports.index') }}" class="vx-btn vx-btn-sm vx-btn-label-primary">Reports</a>
            </div>
            <div class="grid grid-cols-12 items-center gap-4">
                <div class="col-span-12 sm:col-span-5 space-y-4">
                    <div>
                        <p class="text-3xl font-semibold text-[var(--vx-heading)]">{{ $allocatedGpus }}/{{ $totalGpus }}</p>
                        <p class="text-xs text-[var(--vx-muted)]">GPUs Currently Assigned</p>
                    </div>
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="vx-avatar-box size-8 bg-[var(--vx-primary-bg)] text-[var(--vx-primary-fg)] font-semibold">{{ $nodeCount }}</span>
                            <div>
                                <p class="font-medium text-[var(--vx-heading)]">GPU Nodes</p>
                                <p class="text-[var(--vx-muted)]">Registered inventory</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="vx-avatar-box size-8 bg-[var(--vx-success-bg)] text-[var(--vx-success-fg)] font-semibold">{{ $activeAllocations->count() }}</span>
                            <div>
                                <p class="font-medium text-[var(--vx-heading)]">Active Leases</p>
                                <p class="text-[var(--vx-muted)]">Assigned or running</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-7">
                    <div data-vx-chart="utilization-radial" data-chart-payload='@json(["value" => $utilizationPercent])'></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Recent Workloads Table + Activity Timeline -->
<div class="grid grid-cols-12 gap-5">
    <div class="col-span-12 xl:col-span-8">
        <div class="vx-card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                <div>
                    <h3 class="text-lg font-semibold">Recent Workload Requests</h3>
                    <p class="text-xs text-[var(--vx-muted)]">Latest submissions across compute pools</p>
                </div>
                <a href="{{ route('dashboard.workloads.index') }}" class="vx-btn vx-btn-sm vx-btn-label-primary">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="vx-table">
                    <thead>
                        <tr>
                            <th>Code / Project</th>
                            <th>Pool</th>
                            <th>GPUs</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentWorkloads as $wl)
                            @php
                                $prioBadge = match($wl->priority) {
                                    'critical' => 'vx-badge-danger',
                                    'high' => 'vx-badge-warning',
                                    'medium' => 'vx-badge-info',
                                    default => 'vx-badge-secondary',
                                };
                                $statusBadge = match($wl->status) {
                                    'running' => 'vx-badge-success',
                                    'approved', 'scheduled' => 'vx-badge-primary',
                                    'pending' => 'vx-badge-warning',
                                    'rejected' => 'vx-badge-danger',
                                    default => 'vx-badge-secondary',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('dashboard.workloads.show', $wl) }}" class="font-medium text-[var(--vx-heading)] hover:text-[#7367f0]">
                                        {{ $wl->project_name }}
                                    </a>
                                    <span class="block font-mono text-[11px] text-[var(--vx-muted)]">{{ $wl->request_code }} · {{ $wl->owner?->name }}</span>
                                </td>
                                <td>{{ $wl->computePool?->name }}</td>
                                <td class="font-mono font-medium">{{ $wl->requested_gpus }}</td>
                                <td><span class="vx-badge {{ $prioBadge }}">{{ ucfirst($wl->priority) }}</span></td>
                                <td><span class="vx-badge {{ $statusBadge }}">{{ ucfirst($wl->status) }}</span></td>
                                <td>
                                    <a href="{{ route('dashboard.workloads.show', $wl) }}" class="vx-btn vx-btn-sm vx-btn-label-secondary">Inspect</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-8 text-[var(--vx-muted)]">No workload requests yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-span-12 xl:col-span-4">
        <div class="vx-card h-full p-5 sm:p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-semibold">Activity Timeline</h3>
                <a href="{{ route('dashboard.activity-logs.index') }}" class="text-xs font-medium text-[#7367f0] hover:underline">Full Log</a>
            </div>
            <div class="relative space-y-5 pl-6 before:absolute before:left-[7px] before:top-2 before:bottom-2 before:w-px before:bg-[var(--vx-border)]">
                @forelse ($recentLogs as $log)
                    @php
                        $dot = str_contains($log->action, 'approved') || str_contains($log->action, 'started') ? 'bg-[#28c76f]'
                            : (str_contains($log->action, 'rejected') || str_contains($log->action, 'deleted') ? 'bg-[#ff4c51]'
                            : (str_contains($log->action, 'released') ? 'bg-[#00bad1]' : 'bg-[#7367f0]'));
                    @endphp
                    <div class="relative">
                        <span class="absolute -left-[22px] top-1.5 size-3 rounded-full {{ $dot }} ring-4 ring-[var(--vx-card-bg)]"></span>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-medium text-[#7367f0]">{{ $log->action }}</span>
                            <span class="text-[11px] text-[var(--vx-muted)]">{{ $log->created_at?->diffForHumans() }}</span>
                        </div>
                        <p class="mt-0.5 text-xs leading-relaxed text-[var(--vx-body)]">{{ $log->description }}</p>
                    </div>
                @empty
                    <p class="text-sm text-[var(--vx-muted)]">No activity recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
