@extends('layouts.dashboard')

@section('title', 'Activity Logs')

@section('content')
<div>
    <h1 class="text-2xl font-semibold">Workload &amp; Resource Activity Logs</h1>
    <p class="text-sm text-[var(--vx-muted)]">Immutable chronological audit trail covering all mutations and access events (BA 3.5 &amp; 5.3)</p>
</div>

<div class="vx-card overflow-hidden">
    <form method="GET" action="{{ route('dashboard.activity-logs.index') }}" class="flex flex-wrap items-center gap-3 p-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search description..." class="vx-input max-w-xs">
        <select name="action" class="vx-input max-w-[170px]">
            <option value="">All Actions</option>
            @foreach (['auth', 'node', 'pool', 'workload', 'allocation', 'user', 'inquiry'] as $prefix)
                <option value="{{ $prefix }}" @selected(request('action') === $prefix)>{{ ucfirst($prefix) }}</option>
            @endforeach
        </select>
        <select name="user_id" class="vx-input max-w-[190px]">
            <option value="">All Users</option>
            @foreach ($users as $u)
                <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="vx-btn vx-btn-label-primary">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="vx-table">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Actor</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="font-mono text-xs whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i') }}</td>
                        <td class="font-medium text-[var(--vx-heading)]">{{ $log->user?->name ?: 'System' }}</td>
                        <td><span class="vx-badge vx-badge-primary font-mono">{{ $log->action }}</span></td>
                        <td class="text-sm">{{ $log->description }}</td>
                        <td class="font-mono text-xs text-[var(--vx-muted)]">{{ $log->ip_address ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-8 text-[var(--vx-muted)]">No activity logs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())
        <div class="p-4 border-t border-[var(--vx-border)]">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
