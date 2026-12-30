@extends('layouts.dashboard')

@section('title', 'Users & RBAC')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Users &amp; Role-Based Access</h1>
        <p class="text-sm text-[var(--vx-muted)]">Manage accounts, roles, and resource modification permissions (BA 3.5)</p>
    </div>
    @if (auth()->user()->canManageUsers())
        <a href="{{ route('dashboard.users.create') }}" class="vx-btn vx-btn-primary">+ Add User Account</a>
    @endif
</div>

<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Total Accounts</p>
        <p class="text-2xl font-semibold mt-1">{{ $stats['total'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Administrators</p>
        <p class="text-2xl font-semibold mt-1 text-[#7367f0]">{{ $stats['admins'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Cloud Managers</p>
        <p class="text-2xl font-semibold mt-1 text-[#00bad1]">{{ $stats['managers'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">AI Engineers</p>
        <p class="text-2xl font-semibold mt-1 text-[#28c76f]">{{ $stats['engineers'] }}</p>
    </div>
</div>

<div class="vx-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="vx-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Workloads</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    @if (auth()->user()->canManageUsers())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    @php
                        $rBadge = match($u->role) {
                            'admin' => 'vx-badge-primary',
                            'manager' => 'vx-badge-info',
                            default => 'vx-badge-secondary',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[var(--vx-primary-bg)] text-xs font-semibold text-[var(--vx-primary-fg)]">{{ $u->initials() }}</span>
                                <div>
                                    <p class="font-semibold text-[var(--vx-heading)]">{{ $u->name }}</p>
                                    <p class="text-xs text-[var(--vx-muted)]">{{ $u->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td><span class="vx-badge {{ $rBadge }}">{{ $u->roleLabel() }}</span></td>
                        <td>{{ $u->department ?: '—' }}</td>
                        <td class="font-mono">{{ $u->workload_requests_count }}</td>
                        <td><span class="vx-badge {{ $u->is_active ? 'vx-badge-success' : 'vx-badge-danger' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-xs">{{ $u->last_login_at?->diffForHumans() ?: 'Never' }}</td>
                        @if (auth()->user()->canManageUsers())
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('dashboard.users.edit', $u) }}" class="vx-btn vx-btn-sm vx-btn-label-primary">Edit</a>
                                    @if ($u->id !== auth()->id())
                                        <form action="{{ route('dashboard.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Delete user {{ $u->email }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="vx-btn vx-btn-sm vx-btn-label-danger">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
