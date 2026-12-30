@extends('layouts.dashboard')

@section('title', $managedUser->exists ? 'Edit User' : 'Create User')

@section('content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold">{{ $managedUser->exists ? 'Edit User: ' . $managedUser->name : 'Add User Account' }}</h1>
        <p class="text-sm text-[var(--vx-muted)]">Assign RBAC role governing access to GPU nodes, pools, approvals, and user administration.</p>
    </div>
    <a href="{{ route('dashboard.users.index') }}" class="vx-btn vx-btn-label-secondary">← Back to Users</a>
</div>

<div class="vx-card max-w-2xl p-6">
    <form action="{{ $managedUser->exists ? route('dashboard.users.update', $managedUser) : route('dashboard.users.store') }}" method="POST" class="space-y-5">
        @csrf
        @if ($managedUser->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="vx-label">Full Name *</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $managedUser->name) }}" class="vx-input">
            </div>
            <div>
                <label for="email" class="vx-label">Email Address *</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $managedUser->email) }}" class="vx-input">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="vx-label">Password {{ $managedUser->exists ? '(leave blank to keep)' : '*' }}</label>
                <input id="password" name="password" type="password" {{ $managedUser->exists ? '' : 'required' }} class="vx-input">
            </div>
            <div>
                <label for="role" class="vx-label">Role *</label>
                <select id="role" name="role" required class="vx-input">
                    <option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Administrator (Full Access)</option>
                    <option value="manager" @selected(old('role', $managedUser->role) === 'manager')>Cloud Manager (Resources &amp; Approvals)</option>
                    <option value="engineer" @selected(old('role', $managedUser->role) === 'engineer')>AI Engineer (Requests &amp; View)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="department" class="vx-label">Department</label>
                <input id="department" name="department" type="text" value="{{ old('department', $managedUser->department) }}" class="vx-input">
            </div>
            <div>
                <label for="job_title" class="vx-label">Job Title</label>
                <input id="job_title" name="job_title" type="text" value="{{ old('job_title', $managedUser->job_title) }}" class="vx-input">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-[var(--vx-heading)] cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $managedUser->is_active)) class="rounded border-[var(--vx-border)] text-[#7367f0] focus:ring-[#7367f0]">
            <span>Account is active and permitted to sign in</span>
        </label>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="vx-btn vx-btn-primary">{{ $managedUser->exists ? 'Save User' : 'Create User' }}</button>
            <a href="{{ route('dashboard.users.index') }}" class="vx-btn vx-btn-label-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
