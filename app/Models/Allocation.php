<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Allocation extends Model
{
    protected $fillable = [
        'allocation_code',
        'workload_request_id',
        'gpu_node_id',
        'compute_pool_id',
        'assigned_by_id',
        'allocated_gpus',
        'status',
        'assigned_at',
        'started_at',
        'completed_at',
        'released_at',
        'release_notes',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'released_at' => 'datetime',
        ];
    }

    public function workloadRequest(): BelongsTo
    {
        return $this->belongsTo(WorkloadRequest::class);
    }

    public function gpuNode(): BelongsTo
    {
        return $this->belongsTo(GpuNode::class);
    }

    public function computePool(): BelongsTo
    {
        return $this->belongsTo(ComputePool::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_id');
    }

    public function durationHours(): ?float
    {
        $start = $this->started_at ?? $this->assigned_at;
        $end = $this->released_at ?? $this->completed_at;
        if (!$start || !$end) {
            return null;
        }

        return round(max(0, $start->diffInMinutes($end) / 60), 1);
    }
}
