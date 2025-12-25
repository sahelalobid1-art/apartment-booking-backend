<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WebAuthController;

// صفحة تسجيل الدخول
Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

// راوتات لوحة تحكم الأدمن
Route::prefix('admin')->middleware(['auth:web', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users/pending', [AdminController::class, 'pendingUsersPage'])->name('admin.users.pending');
    Route::post('/users/approve/{id}', [AdminController::class, 'approveUser'])->name('admin.users.approve');
    Route::post('/users/reject/{id}', [AdminController::class, 'rejectUser'])->name('admin.users.reject');
});
