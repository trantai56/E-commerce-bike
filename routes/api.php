<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminUserController;

// API routes (JSON)
Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::put('/products/{product}', [ProductController::class, 'update']);
Route::delete('/products/{product}', [ProductController::class, 'destroy']);

// API Categories
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);     // GET all categories
    Route::post('/', [CategoryController::class, 'store']);    // CREATE category
    Route::get('/{category}', [CategoryController::class, 'show']);  // GET category by id
    Route::put('/{category}', [CategoryController::class, 'update']); // UPDATE category
    Route::delete('/{category}', [CategoryController::class, 'destroy']); // DELETE category
});

//user api
Route::prefix('users')->group(function () {
    Route::get('/', [AdminUserController::class, 'index']);
    Route::post('/', [AdminUserController::class, 'store']);
    Route::get('/{user}', [AdminUserController::class, 'show']);
    Route::put('/{user}', [AdminUserController::class, 'update']);
    Route::delete('/{user}', [AdminUserController::class, 'destroy']);
});