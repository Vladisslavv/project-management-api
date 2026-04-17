<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');


// Main app routes
Route::group(['middleware' => 'auth:sanctum'], function () {

    // Projects
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::patch('/projects/{project}', [ProjectController::class, 'update'])
        ->can('update', 'project');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])
        ->can('delete', 'project');

    // Tasks
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->can('update', 'task');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->can('delete', 'task');
    Route::post('/tasks/{task}/assign', [TaskController::class, 'assign'])->can('delete', 'task');


});
