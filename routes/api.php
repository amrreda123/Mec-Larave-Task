<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\CheckAdminToken;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class)->except(['destroy']);

Route::get('tasks', [TaskController::class, 'index']);
Route::post('tasks', [TaskController::class, 'store']);
Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus']);

Route::middleware('admin.token')->group(function () {
    Route::delete('categories/{category}', [CategoryController::class, 'destroy']);
    Route::delete('tasks/{task}', [TaskController::class, 'destroy']);
});


/**
 * {
    "name": "Backend Development"
    }
    
 * {
    "title": "Finish Laravel Task",
    "description": "Complete the API for the university project",
    "category_id": 1
    }
 *
 *
 */
