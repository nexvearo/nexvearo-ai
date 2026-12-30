@extends('layouts.dashboard')

@section('title', 'GPU Nodes')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">GPU Node Registry</h1>
        <p class="text-sm text-[var(--vx-muted)]">Hardware inventory, VRAM capacity, and live allocation availability (BA 3.1)</p>
    </div>
    @if (auth()->user()->canManageResources())
        <a href="{{ route('dashboard.gpu-nodes.create') }}" class="vx-btn vx-btn-primary">+ Register GPU Node</a>
    @endif
</div>

<!-- KPI Strip -->
<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Registered Nodes</p>
        <p class="text-2xl font-semibold mt-1">{{ $stats['nodes'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Total GPUs</p>
        <p class="text-2xl font-semibold mt-1 text-[#7367f0]">{{ $stats['total_gpus'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Allocated GPUs</p>
        <p class="text-2xl font-semibold mt-1 text-[#28c76f]">{{ $stats['allocated_gpus'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Maintenance Nodes</p>
        <p class="text-2xl font-semibold mt-1 text-[#ff9f43]">{{ $stats['maintenance'] }}</p>
    </div>
</div>

<!-- Filter + Table -->
<div class="vx-card overflow-hidden">
    <form method="GET" action="{{ route('dashboard.gpu-nodes.index') }}" class="flex flex-wrap items-center gap-3 p-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search hostname, model, rack..." class="vx-input max-w-xs">
        <select name="pool_id" class="vx-input max-w-[190px]">
            <option value="">All Compute Pools</option>
            @foreach ($pools as $pool)
                <option value="{{ $pool->id }}" @selected(request('pool_id') == $pool->id)>{{ $pool->name }}</option>
            @endforeach
        </select>
        <select name="status" class="vx-input max-w-[160px]">
            <option value="">All Statuses</option>
            <option value="available" @selected(request('status') === 'available')>Available</option>
            <option value="allocated" @selected(request('status') === 'allocated')>Allocated</option>
            <option value="maintenance" @selected(request('status') === 'maintenance')>Maintenance</option>
        </select>
        <button type="submit" class="vx-btn vx-btn-label-primary">Filter</button>
        @if (request()->hasAny(['search', 'pool_id', 'status']))
            <a href="{{ route('dashboard.gpu-nodes.index') }}" class="vx-btn vx-btn-label-secondary">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="vx-table">
            <thead>
                <tr>
                    <th>Hostname / Rack</th>
                    <th>Compute Pool</th>
                    <th>GPU Model</th>
                    <th>Total VRAM</th>
                    <th>Allocation</th>
                    <th>Status</th>
                    @if (auth()->user()->canManageResources())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($nodes as $node)
                    @php
                        $pct = $node->utilizationPercent();
                        $badge = match($node->status) {
                            'available' => 'vx-badge-success',
                            'allocated' => 'vx-badge-primary',
                            default => 'vx-badge-warning',
                        };
                    @endphp
                    <tr>
                        <td>
                            <p class="font-mono text-sm font-semibold text-[var(--vx-heading)]">{{ $node->hostname }}</p>
                            <span class="text-xs text-[var(--vx-muted)]">{{ $node->datacenter ?: '—' }}</span>
                        </td>
                        <td>
                            <span class="font-medium text-[var(--vx-heading)]">{{ $node->computePool?->name }}</span>
                            <span class="block font-mono text-[11px] text-[var(--vx-muted)]">{{ $node->computePool?->code }}</span>
                        </td>
                        <td>
                            <p class="text-[var(--vx-heading)] font-medium">{{ $node->gpu_model }}</p>
                            <span class="text-xs text-[var(--vx-muted)]">{{ $node->interconnect ?: 'Standard PCIe' }}</span>
                        </td>
                        <td class="font-mono">{{ $node->total_vram_gb }} GB</td>
                        <td class="min-w-[150px]">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-mono">{{ $node->allocated_gpus }}/{{ $node->gpu_count }} GPUs</span>
                                <span class="font-semibold">{{ $pct }}%</span>
                            </div>
                            <div class="vx-progress"><span class="bg-[#7367f0]" style="width: {{ $pct }}%"></span></div>
                        </td>
                        <td><span class="vx-badge {{ $badge }}">{{ ucfirst($node->status) }}</span></td>
                        @if (auth()->user()->canManageResources())
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('dashboard.gpu-nodes.edit', $node) }}" class="vx-btn vx-btn-sm vx-btn-label-primary">Edit</a>
                                    <form action="{{ route('dashboard.gpu-nodes.destroy', $node) }}" method="POST" onsubmit="return confirm('Delete node {{ $node->hostname }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="vx-btn vx-btn-sm vx-btn-label-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-8 text-[var(--vx-muted)]">No GPU nodes match your filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($nodes->hasPages())
        <div class="p-4 border-t border-[var(--vx-border)]">{{ $nodes->links() }}</div>
    @endif
</div>
@endsection
