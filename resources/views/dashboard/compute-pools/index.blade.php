@extends('layouts.dashboard')

@section('title', 'Compute Pools')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Compute Pool Management</h1>
        <p class="text-sm text-[var(--vx-muted)]">Organize GPU capacity by cluster, environment, or department (BA 3.1)</p>
    </div>
    @if (auth()->user()->canManageResources())
        <a href="{{ route('dashboard.compute-pools.create') }}" class="vx-btn vx-btn-primary">+ Create Compute Pool</a>
    @endif
</div>

<!-- Pool Cards Grid -->
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    @forelse ($pools as $pool)
        @php
            $util = $pool->utilizationPercent();
            $envBadge = match($pool->environment) {
                'production' => 'vx-badge-primary',
                'research' => 'vx-badge-info',
                'staging' => 'vx-badge-warning',
                default => 'vx-badge-secondary',
            };
        @endphp
        <div class="vx-card p-6 flex flex-col justify-between gap-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg font-semibold">{{ $pool->name }}</h2>
                        <span class="vx-badge {{ $envBadge }}">{{ ucfirst($pool->environment) }}</span>
                    </div>
                    <p class="font-mono text-xs text-[var(--vx-muted)] mt-1">{{ $pool->code }} · {{ $pool->cluster_name }}</p>
                </div>
                <span class="vx-badge {{ $pool->status === 'active' ? 'vx-badge-success' : 'vx-badge-secondary' }}">{{ ucfirst($pool->status) }}</span>
            </div>

            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="rounded-md bg-[var(--vx-body-bg)] p-3">
                    <p class="text-xl font-semibold text-[var(--vx-heading)]">{{ $pool->totalGpus() }}</p>
                    <p class="text-[11px] text-[var(--vx-muted)]">Total GPUs</p>
                </div>
                <div class="rounded-md bg-[var(--vx-primary-bg)] p-3">
                    <p class="text-xl font-semibold text-[var(--vx-primary-fg)]">{{ $pool->allocatedGpus() }}</p>
                    <p class="text-[11px] text-[var(--vx-primary-fg)]">Allocated</p>
                </div>
                <div class="rounded-md bg-[var(--vx-success-bg)] p-3">
                    <p class="text-xl font-semibold text-[var(--vx-success-fg)]">{{ $pool->availableGpus() }}</p>
                    <p class="text-[11px] text-[var(--vx-success-fg)]">Available</p>
                </div>
            </div>

            <div class="space-y-1.5">
                <div class="flex justify-between text-xs">
                    <span>Utilization ({{ $pool->gpu_nodes_count }} nodes · {{ $pool->workload_requests_count }} workloads)</span>
                    <span class="font-semibold text-[var(--vx-heading)]">{{ $util }}%</span>
                </div>
                <div class="vx-progress"><span class="bg-[#7367f0]" style="width: {{ $util }}%"></span></div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-[var(--vx-border)] text-xs text-[var(--vx-muted)]">
                <span>{{ $pool->department }} · {{ $pool->region }}</span>
                @if (auth()->user()->canManageResources())
                    <div class="flex items-center gap-2">
                        <a href="{{ route('dashboard.compute-pools.edit', $pool) }}" class="vx-btn vx-btn-sm vx-btn-label-primary">Edit</a>
                        <form action="{{ route('dashboard.compute-pools.destroy', $pool) }}" method="POST" onsubmit="return confirm('Delete compute pool {{ $pool->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="vx-btn vx-btn-sm vx-btn-label-danger">Delete</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="vx-card col-span-2 p-10 text-center text-[var(--vx-muted)]">No compute pools created yet.</div>
    @endforelse
</div>
@endsection
