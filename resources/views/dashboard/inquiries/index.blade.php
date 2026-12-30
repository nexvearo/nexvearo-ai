@extends('layouts.dashboard')

@section('title', 'Web Inquiries')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">Landing Website Inquiries</h1>
        <p class="text-sm text-[var(--vx-muted)]">Demo and enterprise inquiries submitted through nexvearo.com/contact</p>
    </div>
</div>

<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Total Inquiries</p>
        <p class="text-2xl font-semibold mt-1">{{ $counts['all'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">New</p>
        <p class="text-2xl font-semibold mt-1 text-[#7367f0]">{{ $counts['new'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Contacted</p>
        <p class="text-2xl font-semibold mt-1 text-[#00bad1]">{{ $counts['contacted'] }}</p>
    </div>
    <div class="vx-card p-5">
        <p class="text-xs text-[var(--vx-muted)]">Qualified</p>
        <p class="text-2xl font-semibold mt-1 text-[#28c76f]">{{ $counts['qualified'] }}</p>
    </div>
</div>

<div class="vx-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="vx-table">
            <thead>
                <tr>
                    <th>Contact / Company</th>
                    <th>Type / Office</th>
                    <th>GPU Fleet</th>
                    <th>Message</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inquiries as $inq)
                    <tr>
                        <td>
                            <p class="font-semibold text-[var(--vx-heading)]">{{ $inq->full_name }}</p>
                            <p class="text-xs text-[var(--vx-muted)]">{{ $inq->company_name }} · {{ $inq->work_email }}</p>
                        </td>
                        <td class="text-xs">
                            <span class="vx-badge vx-badge-secondary">{{ ucfirst($inq->inquiry_type) }}</span>
                            <span class="block mt-1 text-[var(--vx-muted)] uppercase">{{ $inq->preferred_office }}</span>
                        </td>
                        <td class="font-mono text-xs">{{ $inq->gpu_fleet_size ?: '—' }}</td>
                        <td class="max-w-xs text-xs leading-relaxed">{{ $inq->message }}</td>
                        <td>
                            <form action="{{ route('dashboard.inquiries.status', $inq) }}" method="POST" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="vx-input !py-1.5 !text-xs w-[120px]">
                                    @foreach (['new', 'contacted', 'qualified', 'closed'] as $st)
                                        <option value="{{ $st }}" @selected($inq->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-8 text-[var(--vx-muted)]">No contact inquiries yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($inquiries->hasPages())
        <div class="p-4 border-t border-[var(--vx-border)]">{{ $inquiries->links() }}</div>
    @endif
</div>
@endsection
