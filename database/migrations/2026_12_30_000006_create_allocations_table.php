<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allocations', function (Blueprint $table) {
            $table->id();
            $table->string('allocation_code', 32)->unique();
            $table->foreignId('workload_request_id')->constrained('workload_requests')->cascadeOnDelete();
            $table->foreignId('gpu_node_id')->constrained('gpu_nodes')->cascadeOnDelete();
            $table->foreignId('compute_pool_id')->constrained('compute_pools')->cascadeOnDelete();
            $table->foreignId('assigned_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('allocated_gpus');
            $table->string('status', 30)->default('assigned');
            $table->timestamp('assigned_at');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->text('release_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allocations');
    }
};
