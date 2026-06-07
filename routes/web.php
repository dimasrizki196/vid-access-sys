<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Customer\AccessRequestController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\Admin\AccessRequestController as AdminRequestController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Customer\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // --- DASHBOARD (Customer) ---
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/catalog/{video}', [CatalogController::class, 'show'])->name('catalog.show');
    Route::get('/video/{video}/stream', [CatalogController::class, 'stream'])->name('video.stream');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/request-access', [AccessRequestController::class, 'store'])->name('access.request');
    Route::get('/my-requests', [AccessRequestController::class, 'index'])->name('access.my-requests');

    // --- ADMIN ROUTES ---
    Route::middleware(['checkRole:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        // Kelola Video
        Route::resource('videos', AdminVideoController::class);
        Route::get('/video/stream/{video}', [AdminVideoController::class, 'stream'])->name('video.stream');
        // Kelola Category
        Route::resource('categories', AdminCategoryController::class);

        // Kelola Request
        Route::get('requests', [AdminRequestController::class, 'index'])->name('requests.index');
        Route::patch('requests/{id}/approve', [AdminRequestController::class, 'approve'])->name('requests.approve');
        Route::patch('requests/{id}/reject', [AdminRequestController::class, 'reject'])->name('requests.reject');
    });

    // --- PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
