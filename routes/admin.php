<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AdminPinCodeController;

Route::middleware(['auth', 'is_admin'])->name('admin.')->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Pin Code Requests
    Route::get('/pin-requests', [AdminPinCodeController::class, 'index'])->name('pin.requests');
    Route::post('/pin-requests/approve/{id}', [AdminPinCodeController::class, 'approve'])->name('pin.approve');
    Route::post('/pin-requests/reject', [AdminPinCodeController::class, 'reject'])->name('pin.reject');
});
