<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);
    Route::get('{id}', [TaskController::class, 'getById']);
    Route::post('/', [TaskController::class, 'store']);
    Route::put('{id}/status', [TaskController::class, 'updateStatus']);

    Route::prefix('comments')->group(function () {
        Route::post('{task_id}', [CommentController::class, 'store']);
    });
});
