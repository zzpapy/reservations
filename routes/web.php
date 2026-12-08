<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreneauController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/creneaux', [CreneauController::class, 'index'])->name('creneaux.index');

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