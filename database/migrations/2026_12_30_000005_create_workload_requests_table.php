<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workload_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code', 32)->unique();
            $table->string('project_name', 160);
            $table->text('description');
            $table->foreignId('compute_pool_id')->constrained('compute_pools')->cascadeOnDelete();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('gpu_model_preference', 80)->nullable();
            $table->unsignedSmallInteger('requested_gpus');
            $table->unsignedInteger('estimated_hours')->default(24);
            $table->string('priority', 20)->default('medium');
            $table->string('status', 30)->default('pending');
            $table->timestamp('target_start_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workload_requests');
    }
};
