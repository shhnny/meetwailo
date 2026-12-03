<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\WaitingItemController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

// Everything below needs a Sanctum token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);
    Route::patch('/user', [AuthController::class, 'update']);

    Route::get('/settings', [SettingsController::class, 'show']);
    Route::patch('/settings', [SettingsController::class, 'update']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/dashboard', DashboardController::class);

    Route::apiResource('waiting-items', WaitingItemController::class);
    Route::post('/waiting-items/{waitingItem}/status', [StatusController::class, 'update']);

    // Chat with Wailo
    Route::prefix('chat')->group(function () {
        Route::get('/conversations', [ChatController::class, 'index']);
        Route::get('/conversations/{conversation}', [ChatController::class, 'show']);
        Route::delete('/conversations/{conversation}', [ChatController::class, 'destroy']);

        Route::middleware('throttle:chat')->group(function () {
            Route::post('/conversations', [ChatController::class, 'store']);
            Route::post('/conversations/{conversation}/messages', [ChatController::class, 'send']);
        });
    });
});
