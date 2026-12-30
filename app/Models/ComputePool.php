<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComputePool extends Model
{
    protected $fillable = [
        'name',
        'code',
        'cluster_name',
        'environment',
        'department',
        'region',
        'capacity_limit',
        'manager_id',
        'status',
        'description',
    ];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function gpuNodes(): HasMany
    {
        return $this->hasMany(GpuNode::class);
    }

    public function workloadRequests(): HasMany
    {
        return $this->hasMany(WorkloadRequest::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function totalGpus(): int
    {
        return (int) ($this->relationLoaded('gpuNodes')
            ? $this->gpuNodes->sum('gpu_count')
            : $this->gpuNodes()->sum('gpu_count'));
    }

    public function allocatedGpus(): int
    {
        return (int) ($this->relationLoaded('gpuNodes')
            ? $this->gpuNodes->sum('allocated_gpus')
            : $this->gpuNodes()->sum('allocated_gpus'));
    }

    public function availableGpus(): int
    {
        $nodes = $this->relationLoaded('gpuNodes')
            ? $this->gpuNodes
            : $this->gpuNodes()->get();

        return (int) $nodes
            ->where('status', '!=', 'maintenance')
            ->sum(fn (GpuNode $node) => max(0, $node->gpu_count - $node->allocated_gpus));
    }

    public function totalVramGb(): int
    {
        return (int) ($this->relationLoaded('gpuNodes')
            ? $this->gpuNodes->sum('total_vram_gb')
            : $this->gpuNodes()->sum('total_vram_gb'));
    }

    public function utilizationPercent(): int
    {
        $total = $this->totalGpus();
        if ($total === 0) {
            return 0;
        }

        return (int) round(($this->allocatedGpus() / $total) * 100);
    }
}
