<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/products', [App\Http\Controllers\ProductController::class, 'index']);

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/cart', [CartController::class, 'addToCart']);
    Route::get('/cart', [CartController::class, 'show']);
    Route::delete('/cart/{productId}', [CartController::class, 'removeFromCart']);
    Route::post('/checkout', [CheckoutController::class, 'processOrder']);
});
