<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show'])->whereNumber('id');
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show'])->whereNumber('id');

Route::middleware('auth:sanctum')->group(function () {
	Route::get('/profile', [UserController::class, 'profile']);
	Route::post('/logout', [UserController::class, 'logout']);

	Route::post('/products', [ProductController::class, 'store']);
	Route::put('/products/{id}', [ProductController::class, 'update'])->whereNumber('id');
	Route::delete('/products/{id}', [ProductController::class, 'destroy'])->whereNumber('id');

	Route::post('/categories', [CategoryController::class, 'store']);
	Route::put('/categories/{id}', [CategoryController::class, 'update'])->whereNumber('id');
	Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->whereNumber('id');

	Route::get('/cart', [CartController::class, 'index']);
	Route::post('/cart', [CartController::class, 'store']);
	Route::put('/cart/{id}', [CartController::class, 'update'])->whereNumber('id');
	Route::delete('/cart/{id}', [CartController::class, 'destroy'])->whereNumber('id');

	Route::get('/orders', [OrderController::class, 'index']);
	Route::post('/orders', [OrderController::class, 'store']);
});