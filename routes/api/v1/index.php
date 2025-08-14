<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Task\TaskController;
use App\Http\Controllers\Api\V1\User\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    // Task routes
    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('api.tasks.index');
        Route::post('/', [TaskController::class, 'store'])->name('api.tasks.store');
        Route::get('/search', [TaskController::class, 'search'])->name('api.tasks.search');
        Route::get('/my-tasks', [TaskController::class, 'myTasks'])->name('api.tasks.my-tasks');
        Route::get('/statistics', [TaskController::class, 'statistics'])->name('api.tasks.statistics');
        Route::patch('/bulk-update-status', [TaskController::class, 'bulkUpdateStatus'])->name('api.tasks.bulk-update-status');
        
        Route::prefix('{task}')->group(function () {
            Route::get('/', [TaskController::class, 'show'])->name('api.tasks.show');
            Route::put('/', [TaskController::class, 'update'])->name('api.tasks.update');
            Route::delete('/', [TaskController::class, 'destroy'])->name('api.tasks.destroy');
            Route::patch('/status', [TaskController::class, 'updateStatus'])->name('api.tasks.update-status');
        });
    });

    // User routes (admin only)
    Route::middleware(['can:viewAny,App\Models\User'])->prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('api.users.index');
        Route::post('/', [UserController::class, 'store'])->name('api.users.store');
        Route::get('/statistics', [UserController::class, 'statistics'])->name('api.users.statistics');
        
        Route::prefix('{user}')->group(function () {
            Route::get('/', [UserController::class, 'show'])->name('api.users.show');
            Route::put('/', [UserController::class, 'update'])->name('api.users.update');
            Route::delete('/', [UserController::class, 'destroy'])->name('api.users.destroy');
            Route::patch('/role', [UserController::class, 'updateRole'])->name('api.users.update-role');
            Route::patch('/status', [UserController::class, 'updateStatus'])->name('api.users.update-status');
            Route::get('/tasks', [UserController::class, 'userTasks'])->name('api.users.tasks');
            Route::get('/statistics', [UserController::class, 'userStatistics'])->name('api.users.user-statistics');
        });
    });

    // Current user routes
    Route::prefix('me')->group(function () {
        Route::get('/', [UserController::class, 'me'])->name('api.users.me');
        Route::put('/', [UserController::class, 'updateProfile'])->name('api.users.update-profile');
        Route::get('/tasks', [UserController::class, 'myTasks'])->name('api.users.my-tasks');
        Route::get('/statistics', [UserController::class, 'myStatistics'])->name('api.users.my-statistics');
    });
});