<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RecruiterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/jobs', [PublicController::class, 'jobs'])->name('jobs.index');
Route::get('/jobs/{job}', [PublicController::class, 'show'])->name('jobs.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---- Candidate ----
Route::middleware(['auth', 'role:ROLE_CANDIDATE'])->prefix('candidate')->name('candidate.')->group(function () {
    Route::get('/discover', [PublicController::class, 'jobs'])->defaults('app', true)->name('discover');
    Route::get('/applications', [CandidateController::class, 'applications'])->name('applications');
    Route::get('/applications/status', [CandidateController::class, 'status'])->name('status');
    Route::get('/saved', [CandidateController::class, 'saved'])->name('saved');
    Route::post('/jobs/{job}/apply', [CandidateController::class, 'apply'])->name('apply');
    Route::post('/jobs/{job}/save', [CandidateController::class, 'toggleSave'])->name('save');
});

// ---- Recruiter ----
Route::middleware(['auth', 'role:ROLE_RECRUITER'])->prefix('recruiter')->name('recruiter.')->group(function () {
    Route::get('/', [RecruiterController::class, 'dashboard'])->name('dashboard');
    Route::get('/jobs', [RecruiterController::class, 'jobs'])->name('jobs');
    Route::middleware('perm:can_post_jobs')->group(function () {
        Route::get('/jobs/create', [RecruiterController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [RecruiterController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [RecruiterController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}', [RecruiterController::class, 'update'])->name('jobs.update');
        Route::patch('/jobs/{job}/toggle', [RecruiterController::class, 'toggle'])->name('jobs.toggle');
    });
    Route::get('/ats', [RecruiterController::class, 'ats'])->name('ats');
    Route::patch('/applications/{application}/move', [RecruiterController::class, 'move'])->name('move');
    Route::patch('/applications/{application}/review', [RecruiterController::class, 'review'])->name('review');
});

// ---- Super Admin ----
Route::middleware(['auth', 'role:ROLE_ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'team'])->name('team');
    Route::post('/team/invite', [AdminController::class, 'invite'])->name('invite');
    Route::patch('/team/{user}', [AdminController::class, 'update'])->name('update');
    Route::get('/permissions', [AdminController::class, 'permissions'])->name('permissions');
    Route::post('/permissions', [AdminController::class, 'toggle'])->name('permissions.toggle');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::get('/audit', [AdminController::class, 'audit'])->name('audit');
});
