<?php

use App\Http\Controllers\AdminCreneauController;
use App\Http\Controllers\AdminReservationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreneauController;
use App\Http\Controllers\ReservationController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [CreneauController::class, 'index'])->name('creneaux.index');

Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register']);

    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

    Route::get('/mes-reservations', [ReservationController::class, 'index'])
        ->name('reservations.index');
    Route::post('/creneaux/{creneau}/reserver', [ReservationController::class, 'store'])
        ->name('reservations.store');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])
        ->name('reservations.destroy');
});

// Administration : connecté ET admin (middleware EnsureUserIsAdmin)
Route::middleware(['auth', EnsureUserIsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/creneaux', [AdminCreneauController::class, 'index'])->name('creneaux.index');
        Route::post('/creneaux', [AdminCreneauController::class, 'store'])->name('creneaux.store');
        Route::delete('/creneaux/{creneau}', [AdminCreneauController::class, 'destroy'])->name('creneaux.destroy');

        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::delete('/reservations/{reservation}', [AdminReservationController::class, 'destroy'])->name('reservations.destroy');
    });
