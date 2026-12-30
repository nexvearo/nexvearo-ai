@extends('layouts.dashboard')

@section('title', 'Assign GPU Allocation')

@section('content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold">Assign GPU Resource Allocation</h1>
        <p class="text-sm text-[var(--vx-muted)]">Transactions automatically synchronize node `allocated_gpus` and availability state.</p>
    </div>
    <a href="{{ route('dashboard.allocations.index') }}" class="vx-btn vx-btn-label-secondary">← Back to Allocations</a>
</div>

<div class="vx-card max-w-3xl p-6">
    @if ($workloads->isEmpty() || $nodes->isEmpty())
        <div class="rounded-md bg-[var(--vx-warning-bg)] p-4 text-sm text-[var(--vx-warning-fg)]">
            Ensure you have at least one approved/scheduled workload and one available GPU node with free capacity before creating an allocation.
        </div>
    @else
        <form action="{{ route('dashboard.allocations.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="workload_request_id" class="vx-label">Approved Workload Request *</label>
                <select id="workload_request_id" name="workload_request_id" required class="vx-input">
                    <option value="">Select workload request</option>
                    @foreach ($workloads as $wl)
                        <option value="{{ $wl->id }}" @selected(old('workload_request_id', $selectedWorkloadId) == $wl->id)>
                            {{ $wl->request_code }} — {{ $wl->project_name }} (Needs {{ $wl->requested_gpus }} GPUs · {{ $wl->computePool?->name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="gpu_node_id" class="vx-label">GPU Node with Free Capacity *</label>
                <select id="gpu_node_id" name="gpu_node_id" required data-alloc-node-select class="vx-input">
                    @foreach ($nodes as $node)
                        <option value="{{ $node->id }}" data-available="{{ $node->availableGpus() }}" @selected(old('gpu_node_id') == $node->id)>
                            {{ $node->hostname }} — {{ $node->gpu_model }} ({{ $node->availableGpus() }}/{{ $node->gpu_count }} GPUs free · {{ $node->computePool?->name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="allocated_gpus" class="vx-label">GPUs to Allocate *</label>
                <input id="allocated_gpus" name="allocated_gpus" type="number" min="1" required value="{{ old('allocated_gpus', 1) }}" data-alloc-gpu-input class="vx-input max-w-xs">
                <p data-alloc-gpu-hint class="mt-1 text-xs text-[var(--vx-muted)]"></p>
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-[var(--vx-heading)] cursor-pointer">
                <input type="checkbox" name="start_immediately" value="1" checked class="rounded border-[var(--vx-border)] text-[#7367f0] focus:ring-[#7367f0]">
                <span>Start execution immediately (mark allocation &amp; workload as Running)</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="vx-btn vx-btn-primary">Confirm Allocation</button>
                <a href="{{ route('dashboard.allocations.index') }}" class="vx-btn vx-btn-label-secondary">Cancel</a>
            </div>
        </form>
    @endif
</div>
@endsection
