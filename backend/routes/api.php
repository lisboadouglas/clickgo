<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TravelOrderController;
use App\Http\Controllers\Api\NotificationController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('/user', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });

    Route::prefix('travels')->group(function () {
        Route::get('/', [TravelOrderController::class, 'index']);
        Route::get('/{order}', [TravelOrderController::class, 'show']);
        Route::post('/', [TravelOrderController::class, 'store']);
        Route::patch('/{order}/status', [TravelOrderController::class, 'updateStatus']);
        Route::post('/{order}/cancel', [TravelOrderController::class, 'cancel']);
    });

    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::post('/{notificationId}/read', [NotificationController::class, 'markAsRead']);
    });
});
