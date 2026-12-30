@extends('layouts.dashboard')

@section('title', 'GPU Allocations')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Allocation Tracking &amp; History</h1>
        <p class="text-sm text-[var(--vx-muted)]">Record GPU assignments, execution states, completions, and resource releases (BA 3.3)</p>
    </div>
    @if (auth()->user()->canManageResources())
        <a href="{{ route('dashboard.allocations.create') }}" class="vx-btn vx-btn-primary">+ Allocate GPU Resource</a>
    @endif
</div>

<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Active Allocations</p>
        <p class="text-2xl font-semibold mt-1 text-[#7367f0]">{{ $stats['active'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Running GPUs</p>
        <p class="text-2xl font-semibold mt-1 text-[#28c76f]">{{ $stats['running_gpus'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Completed Runs</p>
        <p class="text-2xl font-semibold mt-1">{{ $stats['completed'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Released Records</p>
        <p class="text-2xl font-semibold mt-1 text-[#00bad1]">{{ $stats['released'] }}</p>
    </div>
</div>

<div class="vx-card overflow-hidden">
    <form method="GET" action="{{ route('dashboard.allocations.index') }}" class="flex flex-wrap items-center gap-3 p-4">
        <select name="status" class="vx-input max-w-[170px]">
            <option value="">All Statuses</option>
            @foreach (['assigned', 'running', 'completed', 'released'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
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
                    <th>Allocation / Workload</th>
                    <th>GPU Node</th>
                    <th>Pool</th>
                    <th>GPUs</th>
                    <th>Status</th>
                    <th>Timeline</th>
                    @if (auth()->user()->canManageResources())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($allocations as $alloc)
                    @php
                        $badge = match($alloc->status) {
                            'running' => 'vx-badge-success',
                            'assigned' => 'vx-badge-primary',
                            'released' => 'vx-badge-info',
                            default => 'vx-badge-secondary',
                        };
                    @endphp
                    <tr>
                        <td>
                            <p class="font-mono text-sm font-semibold text-[var(--vx-heading)]">{{ $alloc->allocation_code }}</p>
                            <a href="{{ route('dashboard.workloads.show', $alloc->workload_request_id) }}" class="text-xs text-[#7367f0] hover:underline">
                                {{ $alloc->workloadRequest?->request_code }} · {{ $alloc->workloadRequest?->project_name }}
                            </a>
                        </td>
                        <td class="font-mono text-xs">{{ $alloc->gpuNode?->hostname }}</td>
                        <td>{{ $alloc->computePool?->name }}</td>
                        <td class="font-mono font-semibold">{{ $alloc->allocated_gpus }}</td>
                        <td><span class="vx-badge {{ $badge }}">{{ ucfirst($alloc->status) }}</span></td>
                        <td class="text-xs">
                            <p>Assigned: {{ $alloc->assigned_at?->format('M d, H:i') }}</p>
                            @if ($alloc->released_at)
                                <p class="text-[#00bad1]">Released: {{ $alloc->released_at->format('M d, H:i') }}</p>
                            @elseif ($alloc->completed_at)
                                <p class="text-[var(--vx-muted)]">Done: {{ $alloc->completed_at->format('M d, H:i') }}</p>
                            @endif
                        </td>
                        @if (auth()->user()->canManageResources())
                            <td>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if ($alloc->status === 'assigned')
                                        <form action="{{ route('dashboard.allocations.start', $alloc) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="vx-btn vx-btn-sm vx-btn-label-success">Start</button>
                                        </form>
                                    @endif
                                    @if (in_array($alloc->status, ['assigned', 'running'], true))
                                        <form action="{{ route('dashboard.allocations.complete', $alloc) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="vx-btn vx-btn-sm vx-btn-label-primary">Complete</button>
                                        </form>
                                        <form action="{{ route('dashboard.allocations.release', $alloc) }}" method="POST" onsubmit="return confirm('Release {{ $alloc->allocated_gpus }} GPU(s) back to pool?')">
                                            @csrf
                                            <button type="submit" class="vx-btn vx-btn-sm vx-btn-label-warning">Release</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-[var(--vx-muted)]">{{ $alloc->durationHours() !== null ? $alloc->durationHours() . 'h hold' : 'Closed' }}</span>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-8 text-[var(--vx-muted)]">No allocation records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($allocations->hasPages())
        <div class="p-4 border-t border-[var(--vx-border)]">{{ $allocations->links() }}</div>
    @endif
</div>
@endsection
