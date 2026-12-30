<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GpuNode extends Model
{
    protected $fillable = [
        'compute_pool_id',
        'hostname',
        'gpu_model',
        'gpu_count',
        'allocated_gpus',
        'vram_per_gpu_gb',
        'total_vram_gb',
        'interconnect',
        'datacenter',
        'status',
        'notes',
    ];

    public function computePool(): BelongsTo
    {
        return $this->belongsTo(ComputePool::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function activeAllocations(): HasMany
    {
        return $this->hasMany(Allocation::class)->whereIn('status', ['assigned', 'running']);
    }

    public function availableGpus(): int
    {
        if ($this->status === 'maintenance') {
            return 0;
        }

        return max(0, (int) $this->gpu_count - (int) $this->allocated_gpus);
    }

    public function utilizationPercent(): int
    {
        if ((int) $this->gpu_count === 0) {
            return 0;
        }

        return (int) round(((int) $this->allocated_gpus / (int) $this->gpu_count) * 100);
    }

    public function syncAllocationState(): void
    {
        $activeCount = (int) $this->allocations()
            ->whereIn('status', ['assigned', 'running'])
            ->sum('allocated_gpus');

        $this->allocated_gpus = min($activeCount, (int) $this->gpu_count);

        if ($this->status !== 'maintenance') {
            $this->status = $this->allocated_gpus >= (int) $this->gpu_count
                ? 'allocated'
                : 'available';
        }

        $this->save();
    }
}
