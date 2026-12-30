<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ComputePool;
use App\Models\GpuNode;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GpuNodeController extends Controller
{
    public function index(Request $request): View
    {
        $query = GpuNode::with('computePool');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('hostname', 'like', "%{$search}%")
                    ->orWhere('gpu_model', 'like', "%{$search}%")
                    ->orWhere('datacenter', 'like', "%{$search}%");
            });
        }

        if ($poolId = $request->input('pool_id')) {
            $query->where('compute_pool_id', $poolId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $nodes = $query->orderBy('hostname')->paginate(12)->withQueryString();
        $pools = ComputePool::orderBy('name')->get();
        $allNodes = GpuNode::all();

        return view('dashboard.gpu-nodes.index', [
            'nodes' => $nodes,
            'pools' => $pools,
            'stats' => [
                'nodes' => $allNodes->count(),
                'total_gpus' => (int) $allNodes->sum('gpu_count'),
                'allocated_gpus' => (int) $allNodes->sum('allocated_gpus'),
                'maintenance' => $allNodes->where('status', 'maintenance')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('dashboard.gpu-nodes.form', [
            'node' => new GpuNode(['status' => 'available', 'gpu_count' => 8, 'vram_per_gpu_gb' => 80]),
            'pools' => ComputePool::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'compute_pool_id' => ['required', 'exists:compute_pools,id'],
            'hostname' => ['required', 'string', 'max:120', 'unique:gpu_nodes,hostname'],
            'gpu_model' => ['required', 'string', 'max:80'],
            'gpu_count' => ['required', 'integer', 'min:1', 'max:64'],
            'vram_per_gpu_gb' => ['required', 'integer', 'min:4', 'max:1024'],
            'interconnect' => ['nullable', 'string', 'max:80'],
            'datacenter' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['available', 'allocated', 'maintenance'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['total_vram_gb'] = (int) $validated['gpu_count'] * (int) $validated['vram_per_gpu_gb'];
        $validated['allocated_gpus'] = 0;

        $node = GpuNode::create($validated);

        ActivityLogger::log('node.created', "Registered GPU node {$node->hostname} ({$node->gpu_count}× {$node->gpu_model}).", $node);

        return redirect()->route('dashboard.gpu-nodes.index')->with('status', "GPU node {$node->hostname} registered successfully.");
    }

    public function edit(GpuNode $gpuNode): View
    {
        return view('dashboard.gpu-nodes.form', [
            'node' => $gpuNode,
            'pools' => ComputePool::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, GpuNode $gpuNode): RedirectResponse
    {
        $validated = $request->validate([
            'compute_pool_id' => ['required', 'exists:compute_pools,id'],
            'hostname' => ['required', 'string', 'max:120', Rule::unique('gpu_nodes', 'hostname')->ignore($gpuNode->id)],
            'gpu_model' => ['required', 'string', 'max:80'],
            'gpu_count' => ['required', 'integer', 'min:' . max(1, (int) $gpuNode->allocated_gpus), 'max:64'],
            'vram_per_gpu_gb' => ['required', 'integer', 'min:4', 'max:1024'],
            'interconnect' => ['nullable', 'string', 'max:80'],
            'datacenter' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['available', 'allocated', 'maintenance'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['total_vram_gb'] = (int) $validated['gpu_count'] * (int) $validated['vram_per_gpu_gb'];

        $gpuNode->update($validated);

        ActivityLogger::log('node.updated', "Updated GPU node {$gpuNode->hostname}.", $gpuNode);

        return redirect()->route('dashboard.gpu-nodes.index')->with('status', "GPU node {$gpuNode->hostname} updated.");
    }

    public function destroy(GpuNode $gpuNode): RedirectResponse
    {
        if ($gpuNode->activeAllocations()->exists()) {
            return back()->with('error', "Cannot delete {$gpuNode->hostname} while active GPU allocations exist. Release them first.");
        }

        $hostname = $gpuNode->hostname;
        $gpuNode->delete();

        ActivityLogger::log('node.deleted', "Removed GPU node {$hostname} from inventory.");

        return redirect()->route('dashboard.gpu-nodes.index')->with('status', "GPU node {$hostname} deleted.");
    }
}
