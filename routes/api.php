<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CreneauController;
use App\Http\Controllers\Api\ReservationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::get('/creneaux', [CreneauController::class, 'index'])->name('api.creneaux.index');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index'])->name('api.reservations.index');
    Route::post('/creneaux/{creneau}/reserver', [ReservationController::class, 'store'])->name('api.reservations.store');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('api.reservations.destroy');
});
