<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\PointController;
use App\Http\Controllers\Api\TableController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::patch('/profile', [AuthController::class, 'updateProfile']);

        Route::get('/home', HomeController::class);

        Route::get('/categories', [MenuController::class, 'categories']);
        Route::get('/menu', [MenuController::class, 'items']);
        Route::get('/top-sales', [MenuController::class, 'topSales']);

        Route::get('/tables', [TableController::class, 'index']);
        Route::post('/tables/check-in', [TableController::class, 'checkIn']);
        Route::post('/tables/check-out', [TableController::class, 'checkOut']);

        Route::get('/points/balance', [PointController::class, 'balance']);
        Route::get('/points/earned', [PointController::class, 'earned']);
        Route::get('/points/redeemed', [PointController::class, 'redeemed']);
        Route::get('/rewards', [PointController::class, 'rewards']);
        Route::post('/rewards/redeem', [PointController::class, 'redeem']);
    });
});
