<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Superadmin\SuperadminController;

// ==========================================
// PUBLIC ROUTES
// ==========================================
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/tentang', [PublicController::class, 'about'])->name('about');
Route::get('/department', [PublicController::class, 'department'])->name('department');
Route::get('/berita', [PublicController::class, 'news'])->name('news');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');

// ==========================================
// ADMIN ROUTES
// ==========================================
// Middleware auth and roles will be applied here
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // CRUD Berita, Event, Galeri, Department (Mencakup editor konten)
    // Route::resource('news', AdminController::class);
    
    // Khusus Bendahara Umum
    Route::middleware(['role:bendahara'])->prefix('finance')->group(function () {
        Route::get('/', [FinanceController::class, 'index'])->name('admin.finance.index');
    });
});

// ==========================================
// SUPERADMIN ROUTES (Hidden URL)
// ==========================================
// Disembunyikan dari public dan admin biasa
Route::prefix('portal-rahasia-x99')->middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/', [SuperadminController::class, 'index'])->name('superadmin.dashboard');
    Route::get('/audit-logs', [SuperadminController::class, 'logs'])->name('superadmin.logs');
    Route::get('/ip-monitor', [SuperadminController::class, 'ipMonitor'])->name('superadmin.ip');
    Route::post('/kill-switch', [SuperadminController::class, 'killSwitch'])->name('superadmin.killswitch');
    Route::post('/backup', [SuperadminController::class, 'triggerBackup'])->name('superadmin.backup');
});
