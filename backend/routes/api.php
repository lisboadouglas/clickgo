<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('/user', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });

    Route::prefix('travel')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\TravelOrderController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Api\TravelOrderController::class, 'store']);
        Route::patch('/{order}/status', [\App\Http\Controllers\Api\TravelOrderController::class, 'updateStatus']);
    });
});
