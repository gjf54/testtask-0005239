<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::resource('categories', CategoryController::class)->only(['update', 'store', 'destroy']);

    Route::resource('products', ProductController::class)->only(['update', 'store', 'destroy']);
});

Route::prefix('auth')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    });

    Route::middleware('guest')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
    });
});

Route::resource('categories', CategoryController::class)->only(['index', 'show']);

Route::resource('products', ProductController::class)->only(['index', 'show']);
