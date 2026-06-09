<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// MODIFICADO: Agregamos '2fa.ensure' para proteger el Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', '2fa.ensure'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/enable-2fa', [TwoFactorController::class, 'enable'])
        ->name('2fa.enable');

    Route::get(
        '/verify-2fa',
        [TwoFactorController::class, 'showVerifyForm']
    )
        ->name('2fa.form');

    Route::post(
        '/verify-2fa',
        [TwoFactorController::class, 'verify']
    )
        ->name('2fa.verify');
});

require __DIR__ . '/auth.php';