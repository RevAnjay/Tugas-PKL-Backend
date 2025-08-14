<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->prefix('user')->group(function () {
    Route::post('{user}/delete', [UserController::class, 'delete']);
    Route::post('{user}/update', [UserController::class, 'update']);
    Route::post('{user}/assign-role', [UserController::class, 'assignRole']);
    Route::get('{user}', [UserController::class, 'getUserData']);
});

Route::middleware('auth:sanctum')->prefix('product')->group(function () {
    Route::get('view/{id}', [ProductController::class, 'getProduct'])->middleware('role:user');
    Route::get('products', [ProductController::class, 'getProducts'])->middleware('role:user');
    Route::post('add', [ProductController::class, 'addProduct'])->middleware('role:seller|moderator|admin');
    Route::post('edit/{id}', [ProductController::class, 'editProduct'])->middleware('role:seller|moderator|admin');
    Route::post('remove/{id}', [ProductController::class, 'removeProduct'])->middleware('role:seller|moderator|admin');
});
