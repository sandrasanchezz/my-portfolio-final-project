<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'portfolio'])->name('home');
Route::post('/contact', [MessageController::class, 'store'])->middleware('throttle:5,1');

Route::middleware(['auth', 'can:owner'])->group(function () {
    Route::get('/dashboard', [ProjectController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{project}', [ProjectController::class, 'update']);
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);
    Route::get('/inbox', [MessageController::class, 'index']);
    Route::patch('/inbox/{message}', [MessageController::class, 'read']);
});

require __DIR__.'/settings.php';
