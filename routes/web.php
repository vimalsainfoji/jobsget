<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

// Public & Logged-in Job Board
Route::get('/', [JobController::class, 'index'])->name('home');
Route::get('/hire', [JobController::class, 'hire'])->name('hire');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

// Guest authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Job Seeker (user) routes
    Route::get('/jobs/{job}/apply', function (\App\Models\Job $job) {
        return redirect()->route('jobs.show', $job);
    })->name('jobs.apply.start');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
    Route::get('/my-applications', [ApplicationController::class, 'myApplications'])->name('applications.my');

    // HR routes (job posting requires active subscription plan)
    Route::prefix('hr')->name('hr.')->group(function () {
        Route::get('/dashboard', [HrController::class, 'dashboard'])->name('dashboard');
        Route::get('/subscription', [HrController::class, 'plans'])->name('subscription.plans');
        Route::get('/subscription/checkout/{plan}', [HrController::class, 'checkout'])->name('subscription.checkout');
        Route::post('/subscription/purchase/{plan}', [HrController::class, 'purchase'])->name('subscription.purchase');

        Route::get('/jobs/create', [HrController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [HrController::class, 'store'])->name('jobs.store');
        Route::delete('/jobs/{job}', [HrController::class, 'destroy'])->name('jobs.destroy');
        Route::get('/jobs/{job}/applicants', [HrController::class, 'applicants'])->name('jobs.applicants');
    });

    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
        Route::get('/jobs', [AdminController::class, 'jobs'])->name('jobs');
        Route::delete('/jobs/{job}', [AdminController::class, 'destroyJob'])->name('jobs.destroy');
        Route::get('/plans', [AdminController::class, 'plans'])->name('plans');
        Route::post('/plans', [AdminController::class, 'storePlan'])->name('plans.store');
        Route::put('/plans/{plan}', [AdminController::class, 'updatePlan'])->name('plans.update');
        Route::patch('/plans/{plan}/toggle', [AdminController::class, 'togglePlan'])->name('plans.toggle');
        Route::get('/subscriptions', [AdminController::class, 'subscriptions'])->name('subscriptions');
    });
});
