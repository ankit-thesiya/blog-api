<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (require token)
Route::middleware('auth:sanctum')->group(function () {
    //  List all blogs
    Route::get('/blogs', [BlogController::class, 'index']);

    // Create a blog
    Route::post('/blogs', [BlogController::class, 'store']);

    // Update a blog
    Route::put('/blogs/{blog}', [BlogController::class, 'update']);

    // Delete a blog
    Route::delete('/blogs/{blog}', [BlogController::class, 'destroy']);

    // Toggle like
    Route::post('/blogs/{blog}/like-toggle', [BlogController::class, 'toggleLike']);
});

// changed test comment