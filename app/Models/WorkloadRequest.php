<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkloadRequest extends Model
{
    protected $fillable = [
        'request_code',
        'project_name',
        'description',
        'compute_pool_id',
        'owner_id',
        'reviewer_id',
        'gpu_model_preference',
        'requested_gpus',
        'estimated_hours',
        'priority',
        'status',
        'target_start_at',
        'reviewed_at',
        'review_notes',
    ];

    protected function casts(): array
    {
        return [
            'target_start_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function computePool(): BelongsTo
    {
        return $this->belongsTo(ComputePool::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function activeAllocatedGpus(): int
    {
        return (int) $this->allocations()
            ->whereIn('status', ['assigned', 'running'])
            ->sum('allocated_gpus');
    }

    public function isEditableBy(User $user): bool
    {
        if ($user->canManageResources()) {
            return true;
        }

        return $this->owner_id === $user->id && $this->status === 'pending';
    }
}
