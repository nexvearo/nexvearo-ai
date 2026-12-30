@extends('layouts.dashboard')

@section('title', $node->exists ? 'Edit GPU Node' : 'Register GPU Node')

@section('content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold">{{ $node->exists ? 'Edit GPU Node: ' . $node->hostname : 'Register GPU Node' }}</h1>
        <p class="text-sm text-[var(--vx-muted)]">Total VRAM is automatically computed from GPU count × VRAM per GPU.</p>
    </div>
    <a href="{{ route('dashboard.gpu-nodes.index') }}" class="vx-btn vx-btn-label-secondary">← Back to Nodes</a>
</div>

<div class="vx-card max-w-3xl p-6">
    <form action="{{ $node->exists ? route('dashboard.gpu-nodes.update', $node) : route('dashboard.gpu-nodes.store') }}" method="POST" class="space-y-5">
        @csrf
        @if ($node->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="hostname" class="vx-label">Hostname *</label>
                <input id="hostname" name="hostname" type="text" required value="{{ old('hostname', $node->hostname) }}" placeholder="gpu-us-h100-03" class="vx-input font-mono">
            </div>
            <div>
                <label for="compute_pool_id" class="vx-label">Compute Pool *</label>
                <select id="compute_pool_id" name="compute_pool_id" required class="vx-input">
                    <option value="">Select pool</option>
                    @foreach ($pools as $pool)
                        <option value="{{ $pool->id }}" @selected(old('compute_pool_id', $node->compute_pool_id) == $pool->id)>{{ $pool->name }} ({{ $pool->code }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
                <label for="gpu_model" class="vx-label">GPU Model *</label>
                <input id="gpu_model" name="gpu_model" type="text" required value="{{ old('gpu_model', $node->gpu_model) }}" placeholder="NVIDIA H100 SXM5" class="vx-input">
            </div>
            <div>
                <label for="gpu_count" class="vx-label">GPU Count *</label>
                <input id="gpu_count" name="gpu_count" type="number" min="{{ max(1, (int) $node->allocated_gpus) }}" max="64" required value="{{ old('gpu_count', $node->gpu_count) }}" class="vx-input">
            </div>
            <div>
                <label for="vram_per_gpu_gb" class="vx-label">VRAM / GPU (GB) *</label>
                <input id="vram_per_gpu_gb" name="vram_per_gpu_gb" type="number" min="4" max="1024" required value="{{ old('vram_per_gpu_gb', $node->vram_per_gpu_gb) }}" class="vx-input">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
                <label for="interconnect" class="vx-label">Interconnect</label>
                <input id="interconnect" name="interconnect" type="text" value="{{ old('interconnect', $node->interconnect) }}" placeholder="NVLink 900 GB/s" class="vx-input">
            </div>
            <div>
                <label for="datacenter" class="vx-label">Datacenter / Rack</label>
                <input id="datacenter" name="datacenter" type="text" value="{{ old('datacenter', $node->datacenter) }}" placeholder="SFO-DC1 Rack A3" class="vx-input">
            </div>
            <div>
                <label for="status" class="vx-label">Availability Status *</label>
                <select id="status" name="status" required class="vx-input">
                    <option value="available" @selected(old('status', $node->status) === 'available')>Available</option>
                    <option value="allocated" @selected(old('status', $node->status) === 'allocated')>Allocated</option>
                    <option value="maintenance" @selected(old('status', $node->status) === 'maintenance')>Maintenance</option>
                </select>
            </div>
        </div>

        <div>
            <label for="notes" class="vx-label">Operational Notes</label>
            <textarea id="notes" name="notes" rows="3" class="vx-input">{{ old('notes', $node->notes) }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="vx-btn vx-btn-primary">{{ $node->exists ? 'Save Changes' : 'Register Node' }}</button>
            <a href="{{ route('dashboard.gpu-nodes.index') }}" class="vx-btn vx-btn-label-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
