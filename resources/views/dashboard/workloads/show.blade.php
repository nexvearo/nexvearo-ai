@extends('layouts.dashboard')

@section('title', $workload->request_code . ' — Workload Details')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <div class="flex items-center gap-2.5">
            <span class="font-mono text-sm font-semibold text-[#7367f0]">{{ $workload->request_code }}</span>
            <span class="vx-badge vx-badge-primary">{{ ucfirst($workload->status) }}</span>
            <span class="vx-badge {{ $workload->priority === 'critical' ? 'vx-badge-danger' : ($workload->priority === 'high' ? 'vx-badge-warning' : 'vx-badge-info') }}">{{ ucfirst($workload->priority) }} Priority</span>
        </div>
        <h1 class="text-2xl font-semibold mt-1">{{ $workload->project_name }}</h1>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('dashboard.workloads.index') }}" class="vx-btn vx-btn-label-secondary">← Back</a>
        @if ($workload->isEditableBy(auth()->user()))
            <a href="{{ route('dashboard.workloads.edit', $workload) }}" class="vx-btn vx-btn-label-primary">Edit</a>
        @endif
        @if (auth()->user()->canManageResources() && in_array($workload->status, ['approved', 'scheduled'], true))
            <a href="{{ route('dashboard.allocations.create', ['workload_id' => $workload->id]) }}" class="vx-btn vx-btn-primary">+ Allocate GPU Nodes</a>
        @endif
    </div>
</div>

<div class="grid grid-cols-12 gap-5">
    <!-- Left Detail Card -->
    <div class="col-span-12 lg:col-span-8 space-y-5">
        <div class="vx-card p-6 space-y-4">
            <h2 class="text-lg font-semibold">Project Specification</h2>
            <p class="text-sm leading-relaxed text-[var(--vx-body)]">{{ $workload->description }}</p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-3 border-t border-[var(--vx-border)] text-sm">
                <div>
                    <p class="text-xs text-[var(--vx-muted)]">Compute Pool</p>
                    <p class="font-semibold text-[var(--vx-heading)] mt-0.5">{{ $workload->computePool?->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-[var(--vx-muted)]">Requested GPUs</p>
                    <p class="font-mono font-semibold text-[#7367f0] mt-0.5">{{ $workload->requested_gpus }} GPUs</p>
                </div>
                <div>
                    <p class="text-xs text-[var(--vx-muted)]">Est. Duration</p>
                    <p class="font-mono font-semibold text-[var(--vx-heading)] mt-0.5">{{ $workload->estimated_hours }} hrs</p>
                </div>
                <div>
                    <p class="text-xs text-[var(--vx-muted)]">Model Preference</p>
                    <p class="font-semibold text-[var(--vx-heading)] mt-0.5">{{ $workload->gpu_model_preference ?: 'Any' }}</p>
                </div>
            </div>
        </div>

        <!-- Linked Allocations -->
        <div class="vx-card overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold">Linked GPU Allocations</h2>
                <span class="text-xs text-[var(--vx-muted)]">{{ $workload->allocations->count() }} record(s)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="vx-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>GPU Node</th>
                            <th>GPUs</th>
                            <th>Status</th>
                            <th>Assigned At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($workload->allocations as $alloc)
                            <tr>
                                <td class="font-mono font-semibold text-[var(--vx-heading)]">{{ $alloc->allocation_code }}</td>
                                <td class="font-mono text-xs">{{ $alloc->gpuNode?->hostname }}</td>
                                <td class="font-mono">{{ $alloc->allocated_gpus }}</td>
                                <td><span class="vx-badge {{ $alloc->status === 'running' ? 'vx-badge-success' : ($alloc->status === 'released' ? 'vx-badge-info' : 'vx-badge-primary') }}">{{ ucfirst($alloc->status) }}</span></td>
                                <td class="text-xs">{{ $alloc->assigned_at?->format('M d, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-6 text-[var(--vx-muted)]">No GPU allocations recorded for this workload yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Governance & Actions -->
    <div class="col-span-12 lg:col-span-4 space-y-5">
        <div class="vx-card p-6 space-y-4">
            <h2 class="text-lg font-semibold">Ownership &amp; Review</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-[var(--vx-muted)]">Owner</span>
                    <span class="font-medium text-[var(--vx-heading)]">{{ $workload->owner?->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[var(--vx-muted)]">Reviewer</span>
                    <span class="font-medium text-[var(--vx-heading)]">{{ $workload->reviewer?->name ?: 'Pending' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[var(--vx-muted)]">Submitted</span>
                    <span class="text-[var(--vx-heading)]">{{ $workload->created_at?->format('M d, Y') }}</span>
                </div>
                @if ($workload->review_notes)
                    <div class="rounded-md bg-[var(--vx-body-bg)] p-3 text-xs">
                        <p class="font-semibold text-[var(--vx-heading)] mb-1">Review Notes</p>
                        <p>{{ $workload->review_notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if (auth()->user()->canApproveWorkloads() && $workload->status === 'pending')
            <div class="vx-card p-6 space-y-4">
                <h2 class="text-base font-semibold">Review Decision</h2>
                <form action="{{ route('dashboard.workloads.approve', $workload) }}" method="POST" class="space-y-2.5">
                    @csrf
                    <input type="text" name="review_notes" placeholder="Optional approval note..." class="vx-input">
                    <button type="submit" class="vx-btn vx-btn-label-success w-full">Approve Workload</button>
                </form>
                <form action="{{ route('dashboard.workloads.reject', $workload) }}" method="POST" class="space-y-2.5 pt-2 border-t border-[var(--vx-border)]">
                    @csrf
                    <input type="text" name="review_notes" placeholder="Reason for rejection..." class="vx-input">
                    <button type="submit" class="vx-btn vx-btn-label-danger w-full">Reject Request</button>
                </form>
            </div>
        @endif

        @if (in_array($workload->status, ['pending', 'approved'], true) && (auth()->user()->canManageResources() || auth()->id() === $workload->owner_id))
            <form action="{{ route('dashboard.workloads.cancel', $workload) }}" method="POST" onsubmit="return confirm('Cancel workload {{ $workload->request_code }}?')">
                @csrf
                <button type="submit" class="vx-btn vx-btn-label-secondary w-full">Cancel Request</button>
            </form>
        @endif
    </div>
</div>
@endsection
