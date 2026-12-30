<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard\ActivityLogController;
use App\Http\Controllers\Dashboard\AllocationController;
use App\Http\Controllers\Dashboard\ComputePoolController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\GpuNodeController;
use App\Http\Controllers\Dashboard\InquiryController;
use App\Http\Controllers\Dashboard\ReportController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\WorkloadRequestController;
use App\Http\Controllers\DeployHookController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NexX1Controller;
use App\Http\Controllers\StripeCheckoutController;
use Illuminate\Support\Facades\Route;

// Automated cPanel Post-Deploy Artisan Webhook (CSRF-exempt, token-protected)
Route::post('/_deploy', DeployHookController::class)->name('deploy.hook');

// Public Landing Website (Phase 01)
Route::get('/', [LandingController::class, 'home'])->name('home');
Route::get('/platform', [LandingController::class, 'platform'])->name('platform');
Route::get('/nvidia-showcase', [LandingController::class, 'nvidiaShowcase'])->name('nvidia.showcase');
Route::get('/nex-x1', [NexX1Controller::class, 'show'])->name('nex.x1');
Route::post('/nex-x1/chat', [NexX1Controller::class, 'chat'])->middleware('throttle:25,1')->name('nex.x1.chat');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('pricing');
Route::post('/pricing/checkout', [StripeCheckoutController::class, 'checkout'])->name('pricing.checkout');
Route::get('/pricing/checkout/success', [StripeCheckoutController::class, 'success'])->name('pricing.checkout.success');
Route::get('/pricing/checkout/cancel', [StripeCheckoutController::class, 'cancel'])->name('pricing.checkout.cancel');
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/contact', [LandingController::class, 'contact'])->name('contact');
Route::post('/contact', [LandingController::class, 'storeContact'])->name('contact.store');
Route::get('/legal/privacy', [LandingController::class, 'privacy'])->name('legal.privacy');
Route::get('/legal/terms', [LandingController::class, 'terms'])->name('legal.terms');
Route::get('/console', [LandingController::class, 'consolePreview'])->name('console.preview');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest')->name('login.attempt');
Route::post('/auth/firebase/google', [LoginController::class, 'firebaseGoogleLogin'])->middleware('guest')->name('login.firebase');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Protected Vuexy Admin Dashboard (Phase 02)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        // GPU Nodes (view: all roles, write: admin/manager)
        Route::get('/gpu-nodes', [GpuNodeController::class, 'index'])->name('gpu-nodes.index');
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/gpu-nodes/create', [GpuNodeController::class, 'create'])->name('gpu-nodes.create');
            Route::post('/gpu-nodes', [GpuNodeController::class, 'store'])->name('gpu-nodes.store');
            Route::get('/gpu-nodes/{gpu_node}/edit', [GpuNodeController::class, 'edit'])->name('gpu-nodes.edit');
            Route::put('/gpu-nodes/{gpu_node}', [GpuNodeController::class, 'update'])->name('gpu-nodes.update');
            Route::delete('/gpu-nodes/{gpu_node}', [GpuNodeController::class, 'destroy'])->name('gpu-nodes.destroy');
        });

        // Compute Pools (view: all roles, write: admin/manager)
        Route::get('/compute-pools', [ComputePoolController::class, 'index'])->name('compute-pools.index');
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/compute-pools/create', [ComputePoolController::class, 'create'])->name('compute-pools.create');
            Route::post('/compute-pools', [ComputePoolController::class, 'store'])->name('compute-pools.store');
            Route::get('/compute-pools/{compute_pool}/edit', [ComputePoolController::class, 'edit'])->name('compute-pools.edit');
            Route::put('/compute-pools/{compute_pool}', [ComputePoolController::class, 'update'])->name('compute-pools.update');
            Route::delete('/compute-pools/{compute_pool}', [ComputePoolController::class, 'destroy'])->name('compute-pools.destroy');
        });

        // Workload Requests (submit: all roles, approve/reject/delete: admin/manager)
        Route::get('/workloads', [WorkloadRequestController::class, 'index'])->name('workloads.index');
        Route::get('/workloads/create', [WorkloadRequestController::class, 'create'])->name('workloads.create');
        Route::post('/workloads', [WorkloadRequestController::class, 'store'])->name('workloads.store');
        Route::get('/workloads/{workload}', [WorkloadRequestController::class, 'show'])->name('workloads.show');
        Route::get('/workloads/{workload}/edit', [WorkloadRequestController::class, 'edit'])->name('workloads.edit');
        Route::put('/workloads/{workload}', [WorkloadRequestController::class, 'update'])->name('workloads.update');
        Route::post('/workloads/{workload}/cancel', [WorkloadRequestController::class, 'cancel'])->name('workloads.cancel');
        Route::middleware('role:admin,manager')->group(function () {
            Route::post('/workloads/{workload}/approve', [WorkloadRequestController::class, 'approve'])->name('workloads.approve');
            Route::post('/workloads/{workload}/reject', [WorkloadRequestController::class, 'reject'])->name('workloads.reject');
            Route::delete('/workloads/{workload}', [WorkloadRequestController::class, 'destroy'])->name('workloads.destroy');
        });

        // Allocations (view: all roles, write: admin/manager)
        Route::get('/allocations', [AllocationController::class, 'index'])->name('allocations.index');
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/allocations/create', [AllocationController::class, 'create'])->name('allocations.create');
            Route::post('/allocations', [AllocationController::class, 'store'])->name('allocations.store');
            Route::post('/allocations/{allocation}/start', [AllocationController::class, 'start'])->name('allocations.start');
            Route::post('/allocations/{allocation}/complete', [AllocationController::class, 'complete'])->name('allocations.complete');
            Route::post('/allocations/{allocation}/release', [AllocationController::class, 'release'])->name('allocations.release');
        });

        // Utilization Reports & CSV Export
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

        // Landing Contact Inquiries (admin/manager)
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
            Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
        });

        // Users & RBAC (list: admin/manager, CRUD: admin)
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
        });
        Route::middleware('role:admin')->group(function () {
            Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });
    });
});
