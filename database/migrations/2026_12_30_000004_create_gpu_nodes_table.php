<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gpu_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compute_pool_id')->constrained('compute_pools')->cascadeOnDelete();
            $table->string('hostname', 120)->unique();
            $table->string('gpu_model', 80);
            $table->unsignedSmallInteger('gpu_count');
            $table->unsignedSmallInteger('allocated_gpus')->default(0);
            $table->unsignedSmallInteger('vram_per_gpu_gb');
            $table->unsignedInteger('total_vram_gb');
            $table->string('interconnect', 80)->nullable();
            $table->string('datacenter', 100)->nullable();
            $table->string('status', 30)->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gpu_nodes');
    }
};
