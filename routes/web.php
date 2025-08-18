<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TreeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PinCodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserPinController;

Route::get('/', fn () => view('auth.login'));

Route::middleware(['auth', 'verified'])->group(function () {
    // Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // User Routes
    Route::prefix('user')->name('user.')->group(function () {
     Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

        Route::get('/buy-pin-code', [PinCodeController::class, 'index'])->name('buy.pin.code');
        Route::post('/buy-pin-code', [PinCodeController::class, 'store'])->name('pin.store');
    });

    Route::get('/my-pins', [UserPinController::class, 'myPins'])->name('user.pins');

    // Tree
    Route::get('/api/tree/{id}', [TreeController::class, 'getTree'])->name('get_Tree');
    Route::get('/tree/{id}', [TreeController::class, 'showTree'])->name('tree.view');

    // Misc
    Route::get('/create-user', [UserController::class, 'create'])->name('user.create');
    Route::post('/register-user', [UserController::class, 'registerUser'])->name('user.register');
    Route::get('/withdraw-History', [UserController::class, 'WDH'])->name('with-draw-history');
    Route::get('/Reward-List', [UserController::class, 'rewardList'])->name('reward-list');
    Route::get('/Product/List', [UserController::class, 'productlist'])->name('product-list');
    Route::get('/Product/Request', [UserController::class, 'productrequest'])->name('product-request');
    Route::get('/Courses', [UserController::class, 'courses'])->name('courses');
});

Route::get('/login', function () {
    if (Auth::check()) {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
    return view('auth.login');
})->name('login');




require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
