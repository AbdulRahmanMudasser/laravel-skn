<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TreeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PinCodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserPinController;
use App\Http\Controllers\Admin\AdminPinCodeController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
// });

// Route::middleware(['auth', 'is_user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
// });

Route::prefix('user')->name('user.')->group(function () {
    Route::get('/buy-pin-code', [PinCodeController::class, 'index'])->name('buy.pin.code');
});

Route::prefix('user')->name('user.')->group(function () {
    Route::get('/buy-pin-code', [PinCodeController::class, 'index'])->name('buy.pin.code');
    Route::post('/buy-pin-code', [PinCodeController::class, 'store'])->name('pin.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/pin-requests', [AdminPinCodeController::class, 'index'])->name('pin.requests');
    Route::post('/pin-requests/approve/{id}', [AdminPinCodeController::class, 'approve'])->name('pin.approve');
});


Route::post('/admin/pin-request/reject', [AdminPinCodeController::class, 'reject'])->name('admin.pin.reject');

Route::get('/my-pins', [UserPinController::class, 'myPins'])->name('user.pins');


Route::get('/create-user', [UserController::class, 'create'])->name('user.create');
Route::post('/register-user', [UserController::class, 'registerUser'])->name('user.register')->middleware('auth');

Route::get('/withdraw-History',[UserController::class, 'WDH'])->name('with-draw-history');

Route::get('/api/tree/{id}', [TreeController::class, 'getTree'])->name('get_Tree');
Route::get('/tree/{id}', [TreeController::class, 'showTree'])->name('tree.view');





require __DIR__.'/auth.php';
