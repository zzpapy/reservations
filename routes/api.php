<?php

use App\Http\Controllers\Api\CreneauController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Toutes les routes de ce fichier sont préfixées par /api
Route::get('/creneaux', [CreneauController::class, 'index'])->name('api.creneaux.index');
