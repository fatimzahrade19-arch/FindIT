<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DashboardController;

Route::middleware('auth:sanctum')->get(
    '/admin/dashboard',
    [DashboardController::class, 'index']
);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/claims', [ClaimController::class, 'store']);

    Route::get('/claims', [ClaimController::class, 'index']);

});

Route::get('/category', [CategoryController::class, 'index']);
Route::post('/category', [CategoryController::class, 'store']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});


Route::get('/items', [ItemController::class, 'index']);

Route::get('/items/{id}', [ItemController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/items', [ItemController::class, 'store']);
    Route::put('/items/{id}', [ItemController::class, 'update']);
    Route::delete('/items/{id}', [ItemController::class, 'destroy']);
});
