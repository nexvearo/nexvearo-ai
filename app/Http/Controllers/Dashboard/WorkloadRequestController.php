<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ComputePool;
use App\Models\User;
use App\Models\WorkloadRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkloadRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = WorkloadRequest::with(['computePool', 'owner', 'reviewer', 'allocations']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($priority = $request->input('priority')) {
            $query->where('priority', $priority);
        }

        if ($poolId = $request->input('pool_id')) {
            $query->where('compute_pool_id', $poolId);
        }

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('request_code', 'like', "%{$search}%")
                    ->orWhere('project_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $workloads = $query->latest()->paginate(12)->withQueryString();

        return view('dashboard.workloads.index', [
            'workloads' => $workloads,
            'pools' => ComputePool::orderBy('name')->get(),
            'counts' => [
                'all' => WorkloadRequest::count(),
                'pending' => WorkloadRequest::where('status', 'pending')->count(),
                'approved' => WorkloadRequest::where('status', 'approved')->count(),
                'active' => WorkloadRequest::whereIn('status', ['scheduled', 'running'])->count(),
                'completed' => WorkloadRequest::where('status', 'completed')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('dashboard.workloads.form', [
            'workload' => new WorkloadRequest([
                'priority' => 'medium',
                'requested_gpus' => 4,
                'estimated_hours' => 24,
                'owner_id' => auth()->id(),
            ]),
            'pools' => ComputePool::where('status', 'active')->orderBy('name')->get(),
            'users' => User::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'project_name' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'compute_pool_id' => ['required', 'exists:compute_pools,id'],
            'owner_id' => ['nullable', 'exists:users,id'],
            'gpu_model_preference' => ['nullable', 'string', 'max:80'],
            'requested_gpus' => ['required', 'integer', 'min:1', 'max:64'],
            'estimated_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'priority' => ['required', Rule::in(['critical', 'high', 'medium', 'low'])],
            'target_start_at' => ['nullable', 'date'],
        ]);

        $nextId = ((int) WorkloadRequest::max('id')) + 1;
        $validated['request_code'] = sprintf('WL-%s-%03d', date('Y'), $nextId);
        $validated['owner_id'] = $user->canManageResources() && !empty($validated['owner_id'])
            ? $validated['owner_id']
            : $user->id;
        $validated['status'] = 'pending';

        $workload = WorkloadRequest::create($validated);

        ActivityLogger::log('workload.created', "Submitted {$workload->request_code} ({$workload->project_name}) requesting {$workload->requested_gpus} GPUs.", $workload);

        return redirect()->route('dashboard.workloads.show', $workload)->with('status', "Workload request {$workload->request_code} submitted for review.");
    }

    public function show(WorkloadRequest $workload): View
    {
        $workload->load(['computePool', 'owner', 'reviewer', 'allocations.gpuNode', 'allocations.assignedBy']);

        return view('dashboard.workloads.show', [
            'workload' => $workload,
        ]);
    }

    public function edit(Request $request, WorkloadRequest $workload): View
    {
        if (!$workload->isEditableBy($request->user())) {
            abort(403, 'You can only edit your own pending workload requests.');
        }

        return view('dashboard.workloads.form', [
            'workload' => $workload,
            'pools' => ComputePool::orderBy('name')->get(),
            'users' => User::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, WorkloadRequest $workload): RedirectResponse
    {
        $user = $request->user();
        if (!$workload->isEditableBy($user)) {
            abort(403, 'You can only update your own pending workload requests.');
        }

        $validated = $request->validate([
            'project_name' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'compute_pool_id' => ['required', 'exists:compute_pools,id'],
            'owner_id' => ['nullable', 'exists:users,id'],
            'gpu_model_preference' => ['nullable', 'string', 'max:80'],
            'requested_gpus' => ['required', 'integer', 'min:1', 'max:64'],
            'estimated_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'priority' => ['required', Rule::in(['critical', 'high', 'medium', 'low'])],
            'target_start_at' => ['nullable', 'date'],
        ]);

        if (!$user->canManageResources()) {
            unset($validated['owner_id']);
        }

        $workload->update($validated);

        ActivityLogger::log('workload.updated', "Updated workload request {$workload->request_code}.", $workload);

        return redirect()->route('dashboard.workloads.show', $workload)->with('status', "Workload {$workload->request_code} updated.");
    }

    public function approve(Request $request, WorkloadRequest $workload): RedirectResponse
    {
        $notes = $request->validate(['review_notes' => ['nullable', 'string', 'max:500']])['review_notes'] ?? null;

        $workload->update([
            'status' => 'approved',
            'reviewer_id' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $notes ?: 'Approved for GPU allocation.',
        ]);

        ActivityLogger::log('workload.approved', "Approved workload request {$workload->request_code} ({$workload->project_name}).", $workload);

        return back()->with('status', "Workload {$workload->request_code} approved and ready for allocation.");
    }

    public function reject(Request $request, WorkloadRequest $workload): RedirectResponse
    {
        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $workload->update([
            'status' => 'rejected',
            'reviewer_id' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $validated['review_notes'] ?: 'Rejected during capacity review.',
        ]);

        ActivityLogger::log('workload.rejected', "Rejected workload request {$workload->request_code}.", $workload);

        return back()->with('status', "Workload {$workload->request_code} marked as rejected.");
    }

    public function cancel(Request $request, WorkloadRequest $workload): RedirectResponse
    {
        $user = $request->user();
        if (!$user->canManageResources() && $workload->owner_id !== $user->id) {
            abort(403, 'You can only cancel your own workload requests.');
        }

        $workload->update(['status' => 'cancelled']);

        ActivityLogger::log('workload.cancelled', "Cancelled workload request {$workload->request_code}.", $workload);

        return back()->with('status', "Workload {$workload->request_code} cancelled.");
    }

    public function destroy(WorkloadRequest $workload): RedirectResponse
    {
        $code = $workload->request_code;
        $workload->delete();

        ActivityLogger::log('workload.deleted', "Deleted workload request {$code}.");

        return redirect()->route('dashboard.workloads.index')->with('status', "Workload {$code} deleted.");
    }
}
