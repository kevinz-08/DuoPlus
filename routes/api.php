<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CardController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProgressController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->group(function () {
    // Cards API
    Route::get('/cards', [CardController::class, 'index']);
    Route::get('/cards/{card}', [CardController::class, 'show']);
    Route::post('/cards/{card}/use', [CardController::class, 'use']);
    Route::get('/cards/search/{code}', [CardController::class, 'searchByCode']);
    Route::post('/cards/{card}/favorite', [CardController::class, 'addToFavorites']);
    Route::get('/cards/favorites', [CardController::class, 'listFavorites']);

    // Lessons API
    Route::get('/lessons', [LessonController::class, 'index']);
    Route::get('/lessons/{lesson}', [LessonController::class, 'show']);
    Route::post('/lessons/{lesson}/start', [LessonController::class, 'start']);
    Route::post('/lessons/{lesson}/complete', [LessonController::class, 'complete']);

    // Progress API
    Route::get('/progress', [ProgressController::class, 'index']);
    Route::get('/progress/user/{user}', [ProgressController::class, 'userProgress']);

    // User API
    Route::get('/users/profile', [UserController::class, 'profile']);
    Route::put('/users/profile', [UserController::class, 'updateProfile']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    // Admin Cards API
    Route::apiResource('cards', CardController::class);
    
    // Admin Lessons API
    Route::apiResource('lessons', LessonController::class);
    
    // Admin Users API
    Route::apiResource('users', UserController::class);
    
    // Reports API
    Route::get('/reports/usage', [ProgressController::class, 'usageReport']);
    Route::get('/reports/progress', [ProgressController::class, 'progressReport']);
});

Route::middleware(['auth:sanctum', 'check.active'])->group(function () {
    Route::get('/perfil', function (Request $request) {
        return response()->json([
            'message' => 'Acceso concedido',
            'User' => $request->user()
        ]);
    });
});
