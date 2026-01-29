<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\UserApiController;

// Public read routes
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{product}', [ProductApiController::class, 'show']);

Route::get('/orders', [OrderApiController::class, 'index']);
Route::get('/orders/{order}', [OrderApiController::class, 'show']);

Route::get('/users', [UserApiController::class, 'index']);
Route::get('/users/{user}', [UserApiController::class, 'show']);

// Protected write routes (enable Sanctum to use auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Products
    Route::post('/products', [ProductApiController::class, 'store']);
    Route::put('/products/{product}', [ProductApiController::class, 'update']);
    Route::delete('/products/{product}', [ProductApiController::class, 'destroy']);

    // Orders
    Route::post('/orders', [OrderApiController::class, 'store']);
    Route::put('/orders/{order}', [OrderApiController::class, 'update']);
    Route::delete('/orders/{order}', [OrderApiController::class, 'destroy']);

    // Users
    Route::post('/users', [UserApiController::class, 'store']);
    Route::put('/users/{user}', [UserApiController::class, 'update']);
    Route::delete('/users/{user}', [UserApiController::class, 'destroy']);
});
