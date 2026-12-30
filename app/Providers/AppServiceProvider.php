<?php

namespace App\Providers;

use App\Models\ContactInquiry;
use App\Models\WorkloadRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.dashboard', function ($view) {
            $pendingWorkloads = 0;
            $newInquiries = 0;

            if (Schema::hasTable('workload_requests')) {
                $pendingWorkloads = WorkloadRequest::where('status', 'pending')->count();
            }
            if (Schema::hasTable('contact_inquiries')) {
                $newInquiries = ContactInquiry::where('status', 'new')->count();
            }

            $view->with([
                'sidebarPendingWorkloads' => $pendingWorkloads,
                'sidebarNewInquiries' => $newInquiries,
            ]);
        });
    }
}
