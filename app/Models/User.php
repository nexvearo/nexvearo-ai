<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'firebase_uid', 'password', 'role', 'department', 'job_title', 'is_active', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function managedPools(): HasMany
    {
        return $this->hasMany(ComputePool::class, 'manager_id');
    }

    public function workloadRequests(): HasMany
    {
        return $this->hasMany(WorkloadRequest::class, 'owner_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isEngineer(): bool
    {
        return $this->role === 'engineer';
    }

    public function canManageResources(): bool
    {
        return in_array($this->role, ['admin', 'manager'], true);
    }

    public function canApproveWorkloads(): bool
    {
        return in_array($this->role, ['admin', 'manager'], true);
    }

    public function canManageUsers(): bool
    {
        return $this->role === 'admin';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'manager' => 'Cloud Manager',
            default => 'AI Engineer',
        };
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: ['N'];
        $letters = collect($parts)->take(2)->map(fn ($p) => strtoupper(substr($p, 0, 1)))->implode('');

        return $letters !== '' ? $letters : 'N';
    }
}
