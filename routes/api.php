<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Produk\ProdukController;
use App\Http\Controllers\Api\Lokasi\LokasiController;
use App\Http\Controllers\Api\Mutasi\MutasiController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\Produk\ProdukLokasiController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Produk
    Route::apiResource('produk', ProdukController::class);
    Route::apiResource('produk-lokasi', ProdukLokasiController::class);
    Route::get('produk/{produk}/mutasi', [ProdukController::class, 'mutasiHistory']);

    // Lokasi
    Route::apiResource('lokasi', LokasiController::class);

    // Mutasi
    Route::apiResource('mutasi', MutasiController::class);

    // User
    Route::apiResource('users', UserController::class);
    Route::get('users/{user}/mutasi', [UserController::class, 'mutasiHistory']);
});