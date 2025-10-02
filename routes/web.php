<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
$router->post ('/login', 'AuthController@login');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cards routes
    Route::resource('cards', CardController::class);
    Route::get('/cards/{card}/play', [CardController::class, 'play'])->name('cards.play');
    Route::post('/cards/{card}/use', [CardController::class, 'use'])->name('cards.use');
    
    // Lessons routes
    Route::resource('lessons', LessonController::class);
    Route::get('/lessons/{lesson}/start', [LessonController::class, 'start'])->name('lessons.start');
    Route::post('/lessons/{lesson}/complete', [LessonController::class, 'complete'])->name('lessons.complete');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('users', AdminController::class);
    Route::resource('cards', CardController::class);
    Route::resource('lessons', LessonController::class);
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});

require __DIR__.'/auth.php';
