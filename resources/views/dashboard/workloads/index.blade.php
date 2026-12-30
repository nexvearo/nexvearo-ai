@extends('layouts.dashboard')

@section('title', 'Workload Requests')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Workload Request Queue</h1>
        <p class="text-sm text-[var(--vx-muted)]">Project intake, priority assignment, approval gates &amp; scheduling status (BA 3.2)</p>
    </div>
    <a href="{{ route('dashboard.workloads.create') }}" class="vx-btn vx-btn-primary">+ Submit Workload Request</a>
</div>

<!-- Status Pills -->
<div class="flex flex-wrap items-center gap-2">
    @foreach ([
        ['', 'All', $counts['all']],
        ['pending', 'Pending', $counts['pending']],
        ['approved', 'Approved', $counts['approved']],
        ['running', 'Running', $counts['active']],
        ['completed', 'Completed', $counts['completed']],
    ] as [$val, $label, $cnt])
        <a href="{{ route('dashboard.workloads.index', array_filter(['status' => $val])) }}" class="vx-btn vx-btn-sm {{ request('status', '') === $val ? 'vx-btn-primary' : 'vx-btn-label-secondary' }}">
            {{ $label }} <span class="opacity-75">({{ $cnt }})</span>
        </a>
    @endforeach
</div>

<div class="vx-card overflow-hidden">
    <form method="GET" action="{{ route('dashboard.workloads.index') }}" class="flex flex-wrap items-center gap-3 p-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or project..." class="vx-input max-w-xs">
        <select name="priority" class="vx-input max-w-[160px]">
            <option value="">All Priorities</option>
            @foreach (['critical', 'high', 'medium', 'low'] as $prio)
                <option value="{{ $prio }}" @selected(request('priority') === $prio)>{{ ucfirst($prio) }}</option>
            @endforeach
        </select>
        <select name="pool_id" class="vx-input max-w-[190px]">
            <option value="">All Pools</option>
            @foreach ($pools as $pool)
                <option value="{{ $pool->id }}" @selected(request('pool_id') == $pool->id)>{{ $pool->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="vx-btn vx-btn-label-primary">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="vx-table">
            <thead>
                <tr>
                    <th>Request / Project</th>
                    <th>Owner</th>
                    <th>Compute Pool</th>
                    <th>GPUs / Hrs</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($workloads as $wl)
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
                            <a href="{{ route('dashboard.workloads.show', $wl) }}" class="font-semibold text-[var(--vx-heading)] hover:text-[#7367f0]">
                                {{ $wl->project_name }}
                            </a>
                            <span class="block font-mono text-[11px] text-[var(--vx-muted)]">{{ $wl->request_code }}</span>
                        </td>
                        <td>{{ $wl->owner?->name }}</td>
                        <td>{{ $wl->computePool?->name }}</td>
                        <td class="font-mono text-xs">{{ $wl->requested_gpus }} GPUs · {{ $wl->estimated_hours }}h</td>
                        <td><span class="vx-badge {{ $prioBadge }}">{{ ucfirst($wl->priority) }}</span></td>
                        <td><span class="vx-badge {{ $statusBadge }}">{{ ucfirst($wl->status) }}</span></td>
                        <td>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <a href="{{ route('dashboard.workloads.show', $wl) }}" class="vx-btn vx-btn-sm vx-btn-label-secondary">View</a>
                                @if (auth()->user()->canApproveWorkloads() && $wl->status === 'pending')
                                    <form action="{{ route('dashboard.workloads.approve', $wl) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="vx-btn vx-btn-sm vx-btn-label-success">Approve</button>
                                    </form>
                                @endif
                                @if (auth()->user()->canManageResources() && $wl->status === 'approved')
                                    <a href="{{ route('dashboard.allocations.create', ['workload_id' => $wl->id]) }}" class="vx-btn vx-btn-sm vx-btn-label-primary">Assign GPUs</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-8 text-[var(--vx-muted)]">No workload requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($workloads->hasPages())
        <div class="p-4 border-t border-[var(--vx-border)]">{{ $workloads->links() }}</div>
    @endif
</div>
@endsection
