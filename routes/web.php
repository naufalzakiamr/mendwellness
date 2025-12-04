<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UnauthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\Admin\PageController as AdminPageController;

// Public Routes
Route::controller(UnauthController::class)->group(function () {
    Route::get("/", "index")->name("home");
    Route::get("/tentang", "about")->name("tentang");
    Route::get("/layanan", "layanan")->name("layanan");
    Route::get("/klinik-kami", "klinikKami");
    Route::get("/kontak", "contact")->name("kontak");
    Route::get("/acknowledgements", "acknowledgements");
    Route::post("/kontak", "submitContactMessage")->name("submitContactMessage");
});



// Reservasi Routes
Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi');
Route::get('/reservasi-sekarang', [ReservasiController::class, 'barcode'])->name('reservasi.barcode');
Route::post('/reservasi/upload-barcode-photo', [ReservasiController::class, 'uploadBarcodePhoto'])->name('reservasi.upload.barcode');

// Admin Routes
Route::get('/admin', [AdminAuthController::class, 'showLoginOrDashboard'])->name('admin');
Route::post('/admin', [AdminAuthController::class, 'login'])->name('admin.login.post');

Route::prefix('admin')->name('admin.')->group(function () {
    // Protected admin routes (require auth)
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        
        // Pages Management
        Route::resource('pages', AdminPageController::class);
        Route::post('/upload-image', [App\Http\Controllers\ImageUploadController::class, 'upload'])->name('upload.image');
        
        // Navigation Management
        Route::resource('navigation', \App\Http\Controllers\Admin\NavigationController::class);
        Route::post('/navigation/update-order', [\App\Http\Controllers\Admin\NavigationController::class, 'updateOrder'])->name('navigation.update-order');
        Route::post('/navigation/{navigationItem}/toggle-visibility', [\App\Http\Controllers\Admin\NavigationController::class, 'toggleVisibility'])->name('navigation.toggle-visibility');
        
        // Static Pages Management
        Route::get('/static-pages/{pageKey}/edit', [\App\Http\Controllers\Admin\StaticPageController::class, 'edit'])->name('static-pages.edit');
        Route::put('/static-pages/{pageKey}', [\App\Http\Controllers\Admin\StaticPageController::class, 'update'])->name('static-pages.update');
    });
});



// Public Pages Routes
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');