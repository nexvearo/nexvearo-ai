<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('work_email', 160);
            $table->string('company_name', 160);
            $table->string('role_title', 120)->nullable();
            $table->string('gpu_fleet_size', 60)->nullable();
            $table->string('inquiry_type', 60)->default('demo');
            $table->string('preferred_office', 40)->default('global');
            $table->text('message');
            $table->string('status', 40)->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');
    }
};
