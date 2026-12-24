<?php

use App\Features\Authentication\Infrastructure\Http\AuthController;
use App\Features\Comparisons\Infrastructure\Http\ComparisonController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/products', [ComparisonController::class, 'catalog']);
    Route::post('/comparisons', [ComparisonController::class, 'compare']);
    Route::get('/comparisons', [ComparisonController::class, 'history']);
});
