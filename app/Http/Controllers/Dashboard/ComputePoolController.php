<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ComputePool;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComputePoolController extends Controller
{
    public function index(Request $request): View
    {
        $query = ComputePool::with(['gpuNodes', 'manager'])
            ->withCount(['gpuNodes', 'workloadRequests']);

        if ($env = $request->input('environment')) {
            $query->where('environment', $env);
        }

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('cluster_name', 'like', "%{$search}%");
            });
        }

        $pools = $query->orderBy('name')->get();

        return view('dashboard.compute-pools.index', [
            'pools' => $pools,
        ]);
    }

    public function create(): View
    {
        return view('dashboard.compute-pools.form', [
            'pool' => new ComputePool(['environment' => 'production', 'status' => 'active', 'capacity_limit' => 16]),
            'managers' => User::whereIn('role', ['admin', 'manager'])->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:compute_pools,name'],
            'code' => ['required', 'string', 'max:40', 'unique:compute_pools,code'],
            'cluster_name' => ['required', 'string', 'max:100'],
            'environment' => ['required', Rule::in(['production', 'staging', 'research', 'development'])],
            'department' => ['required', 'string', 'max:100'],
            'region' => ['required', 'string', 'max:80'],
            'capacity_limit' => ['required', 'integer', 'min:1', 'max:1024'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::in(['active', 'paused'])],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $pool = ComputePool::create($validated);

        ActivityLogger::log('pool.created', "Created compute pool {$pool->name} ({$pool->code}).", $pool);

        return redirect()->route('dashboard.compute-pools.index')->with('status', "Compute pool {$pool->name} created.");
    }

    public function edit(ComputePool $computePool): View
    {
        return view('dashboard.compute-pools.form', [
            'pool' => $computePool,
            'managers' => User::whereIn('role', ['admin', 'manager'])->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ComputePool $computePool): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('compute_pools', 'name')->ignore($computePool->id)],
            'code' => ['required', 'string', 'max:40', Rule::unique('compute_pools', 'code')->ignore($computePool->id)],
            'cluster_name' => ['required', 'string', 'max:100'],
            'environment' => ['required', Rule::in(['production', 'staging', 'research', 'development'])],
            'department' => ['required', 'string', 'max:100'],
            'region' => ['required', 'string', 'max:80'],
            'capacity_limit' => ['required', 'integer', 'min:1', 'max:1024'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::in(['active', 'paused'])],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $computePool->update($validated);

        ActivityLogger::log('pool.updated', "Updated compute pool {$computePool->name} ({$computePool->code}).", $computePool);

        return redirect()->route('dashboard.compute-pools.index')->with('status', "Compute pool {$computePool->name} updated.");
    }

    public function destroy(ComputePool $computePool): RedirectResponse
    {
        if ($computePool->gpuNodes()->exists()) {
            return back()->with('error', "Cannot delete {$computePool->name} while GPU nodes remain assigned to it.");
        }

        $name = $computePool->name;
        $computePool->delete();

        ActivityLogger::log('pool.deleted', "Deleted compute pool {$name}.");

        return redirect()->route('dashboard.compute-pools.index')->with('status', "Compute pool {$name} deleted.");
    }
}
