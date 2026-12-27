<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\creator\CategoryController;
use App\Http\Controllers\creator\MediaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Publik: daftar konten FlipPlay untuk halaman utama & kategori untuk filter/form.
Route::get('media', [MediaController::class, 'index']);
Route::get('media/{media}', [MediaController::class, 'show']);
Route::get('category', [CategoryController::class, 'index']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('category', CategoryController::class)->except(['index', 'show'])->middleware('role:admin')->parameters([
        'category' => 'category'
    ]);

    Route::middleware('role:creator')->group(function () {
        Route::apiResource('media', MediaController::class)->except(['index', 'show'])->parameters([
            'media' => 'media'
        ]);
        Route::put('media/{media}/move', [MediaController::class, 'move']);
    });
});

// Route::apiResource('category', CategoryController::class);
// Route::apiResource('media', MediaController::class)->parameters([
//     'media' => 'media'
// ]);
// Route::put('media/{media}/move', [MediaController::class, 'move']);

