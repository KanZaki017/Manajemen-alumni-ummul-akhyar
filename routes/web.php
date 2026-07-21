<?php

use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;

// Redirect root to dashboard or login
Route::get('/', function () {
    if (Auth::guard('web')->check() || Auth::guard('alumni')->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth:web,alumni'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile Photo Routes
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');

    Route::get('/alumni/check-angkatan', [AlumniController::class, 'checkDataByAngkatan'])->name('alumni.check-angkatan');
    Route::get('/alumni/export-excel', [AlumniController::class, 'exportExcel'])->name('alumni.export-excel');
    Route::get('/alumni/export-preview', [AlumniController::class, 'exportPreview'])->name('alumni.export-preview');
    Route::get('/alumni/live-search', [AlumniController::class, 'liveSearch'])->name('alumni.live-search');
    Route::resource('alumni', AlumniController::class);
});

// Admin Only Routes
Route::middleware(['auth:web'])->group(function () {
    Route::resource('kelola-admin', App\Http\Controllers\AdminController::class)->except(['create', 'show', 'edit']);
});
