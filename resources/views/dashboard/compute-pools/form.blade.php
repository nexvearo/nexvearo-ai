@extends('layouts.dashboard')

@section('title', $pool->exists ? 'Edit Compute Pool' : 'Create Compute Pool')

@section('content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold">{{ $pool->exists ? 'Edit Pool: ' . $pool->name : 'Create Compute Pool' }}</h1>
        <p class="text-sm text-[var(--vx-muted)]">Define department boundaries, environment classification, and capacity targets.</p>
    </div>
    <a href="{{ route('dashboard.compute-pools.index') }}" class="vx-btn vx-btn-label-secondary">← Back to Pools</a>
</div>

<div class="vx-card max-w-3xl p-6">
    <form action="{{ $pool->exists ? route('dashboard.compute-pools.update', $pool) : route('dashboard.compute-pools.store') }}" method="POST" class="space-y-5">
        @csrf
        @if ($pool->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="vx-label">Pool Name *</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $pool->name) }}" placeholder="Training-Prod" class="vx-input">
            </div>
            <div>
                <label for="code" class="vx-label">Pool Code *</label>
                <input id="code" name="code" type="text" required value="{{ old('code', $pool->code) }}" placeholder="POOL-TRN-01" class="vx-input font-mono uppercase">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
                <label for="cluster_name" class="vx-label">Cluster Name *</label>
                <input id="cluster_name" name="cluster_name" type="text" required value="{{ old('cluster_name', $pool->cluster_name) }}" placeholder="nv-us-west-cluster-01" class="vx-input font-mono">
            </div>
            <div>
                <label for="environment" class="vx-label">Environment *</label>
                <select id="environment" name="environment" required class="vx-input">
                    @foreach (['production', 'staging', 'research', 'development'] as $env)
                        <option value="{{ $env }}" @selected(old('environment', $pool->environment) === $env)>{{ ucfirst($env) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="capacity_limit" class="vx-label">Capacity Target (GPUs) *</label>
                <input id="capacity_limit" name="capacity_limit" type="number" min="1" max="1024" required value="{{ old('capacity_limit', $pool->capacity_limit) }}" class="vx-input">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
                <label for="department" class="vx-label">Department *</label>
                <input id="department" name="department" type="text" required value="{{ old('department', $pool->department) }}" placeholder="Foundation Models" class="vx-input">
            </div>
            <div>
                <label for="region" class="vx-label">Region *</label>
                <input id="region" name="region" type="text" required value="{{ old('region', $pool->region) }}" placeholder="San Francisco, USA" class="vx-input">
            </div>
            <div>
                <label for="status" class="vx-label">Status *</label>
                <select id="status" name="status" required class="vx-input">
                    <option value="active" @selected(old('status', $pool->status) === 'active')>Active</option>
                    <option value="paused" @selected(old('status', $pool->status) === 'paused')>Paused</option>
                </select>
            </div>
        </div>

        <div>
            <label for="manager_id" class="vx-label">Pool Manager</label>
            <select id="manager_id" name="manager_id" class="vx-input">
                <option value="">Unassigned</option>
                @foreach ($managers as $mgr)
                    <option value="{{ $mgr->id }}" @selected(old('manager_id', $pool->manager_id) == $mgr->id)>{{ $mgr->name }} ({{ $mgr->roleLabel() }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="description" class="vx-label">Description</label>
            <textarea id="description" name="description" rows="3" class="vx-input">{{ old('description', $pool->description) }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="vx-btn vx-btn-primary">{{ $pool->exists ? 'Save Pool' : 'Create Pool' }}</button>
            <a href="{{ route('dashboard.compute-pools.index') }}" class="vx-btn vx-btn-label-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
