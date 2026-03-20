<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;

Route::post('login', [AuthController::class, 'login'])->name('login');

Route::post('health', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is reachable'
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('posts', [PostController::class, 'store']);
    Route::get('posts', [PostController::class, 'index']);
    Route::patch('posts/{post}', [PostController::class, 'update']);
    Route::delete('posts/{post}', [PostController::class, 'destroy']);
    Route::post('posts/{post}/approve', [PostController::class, 'approve']);
    Route::post('posts/{post}/reject', [PostController::class, 'reject']);
});
