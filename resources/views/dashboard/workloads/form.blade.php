@extends('layouts.dashboard')

@section('title', $workload->exists ? 'Edit Workload Request' : 'New Workload Request')

@section('content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold">{{ $workload->exists ? 'Edit ' . $workload->request_code : 'Submit Workload Request' }}</h1>
        <p class="text-sm text-[var(--vx-muted)]">Specify project scope, target compute pool, GPU requirement, and priority tier.</p>
    </div>
    <a href="{{ route('dashboard.workloads.index') }}" class="vx-btn vx-btn-label-secondary">← Back to Workloads</a>
</div>

<div class="vx-card max-w-3xl p-6">
    <form action="{{ $workload->exists ? route('dashboard.workloads.update', $workload) : route('dashboard.workloads.store') }}" method="POST" class="space-y-5">
        @csrf
        @if ($workload->exists) @method('PUT') @endif

        <div>
            <label for="project_name" class="vx-label">Project / Workload Name *</label>
            <input id="project_name" name="project_name" type="text" required value="{{ old('project_name', $workload->project_name) }}" placeholder="Foundation Model Fine-Tune v3" class="vx-input">
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="compute_pool_id" class="vx-label">Target Compute Pool *</label>
                <select id="compute_pool_id" name="compute_pool_id" required class="vx-input">
                    <option value="">Select pool</option>
                    @foreach ($pools as $pool)
                        <option value="{{ $pool->id }}" @selected(old('compute_pool_id', $workload->compute_pool_id) == $pool->id)>{{ $pool->name }} ({{ $pool->availableGpus() }} GPUs free)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="gpu_model_preference" class="vx-label">Preferred GPU Model</label>
                <select id="gpu_model_preference" name="gpu_model_preference" class="vx-input">
                    <option value="">Any compatible GPU</option>
                    @foreach (['NVIDIA H100 SXM5', 'NVIDIA A100 80GB', 'NVIDIA L40S 48GB'] as $model)
                        <option value="{{ $model }}" @selected(old('gpu_model_preference', $workload->gpu_model_preference) === $model)>{{ $model }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
                <label for="requested_gpus" class="vx-label">Requested GPUs *</label>
                <input id="requested_gpus" name="requested_gpus" type="number" min="1" max="64" required value="{{ old('requested_gpus', $workload->requested_gpus) }}" class="vx-input">
            </div>
            <div>
                <label for="estimated_hours" class="vx-label">Estimated Hours *</label>
                <input id="estimated_hours" name="estimated_hours" type="number" min="1" max="720" required value="{{ old('estimated_hours', $workload->estimated_hours) }}" class="vx-input">
            </div>
            <div>
                <label for="priority" class="vx-label">Priority *</label>
                <select id="priority" name="priority" required class="vx-input">
                    @foreach (['critical', 'high', 'medium', 'low'] as $p)
                        <option value="{{ $p }}" @selected(old('priority', $workload->priority) === $p)>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="target_start_at" class="vx-label">Target Start Date</label>
                <input id="target_start_at" name="target_start_at" type="datetime-local" value="{{ old('target_start_at', $workload->target_start_at?->format('Y-m-d\TH:i')) }}" class="vx-input">
            </div>
            @if (auth()->user()->canManageResources())
                <div>
                    <label for="owner_id" class="vx-label">Workload Owner</label>
                    <select id="owner_id" name="owner_id" class="vx-input">
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" @selected(old('owner_id', $workload->owner_id) == $u->id)>{{ $u->name }} ({{ $u->roleLabel() }})</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>

        <div>
            <label for="description" class="vx-label">Technical Description &amp; Justification *</label>
            <textarea id="description" name="description" rows="4" required placeholder="Describe training/inference objective, dataset footprint, and expected release criteria..." class="vx-input">{{ old('description', $workload->description) }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="vx-btn vx-btn-primary">{{ $workload->exists ? 'Save Changes' : 'Submit Request' }}</button>
            <a href="{{ route('dashboard.workloads.index') }}" class="vx-btn vx-btn-label-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
