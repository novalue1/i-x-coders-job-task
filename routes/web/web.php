<?php
declare(strict_types=1);

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CmsAuthController;
use App\Http\Controllers\Web\ClientController;
use App\Http\Controllers\Web\CmsController;
use App\Http\Controllers\Web\ClientTaskController;
use App\Http\Controllers\Web\CmsTaskController;
use App\Http\Controllers\Web\CmsUserController;
use App\Http\Controllers\Web\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::prefix('client')->name('client.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
        Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    });

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
        
        Route::get('/tasks', [ClientTaskController::class, 'index'])->name('tasks.index');
        Route::get('/tasks/create', [ClientTaskController::class, 'create'])->name('tasks.create');
        Route::post('/tasks', [ClientTaskController::class, 'store'])->name('tasks.store');
        Route::get('/tasks/{task}', [ClientTaskController::class, 'show'])->name('tasks.show');
        Route::get('/tasks/{task}/edit', [ClientTaskController::class, 'edit'])->name('tasks.edit');
        Route::put('/tasks/{task}', [ClientTaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}', [ClientTaskController::class, 'destroy'])->name('tasks.destroy');
        Route::patch('/tasks/{task}/status', [ClientTaskController::class, 'updateStatus'])->name('tasks.update-status');
        Route::get('/tasks-statistics', [ClientTaskController::class, 'statistics'])->name('tasks.statistics');
        
        Route::get('/profile', [ClientController::class, 'profile'])->name('profile.show');
        Route::put('/profile', [ClientController::class, 'updateProfile'])->name('profile.update');
        Route::get('/profile/statistics', [ClientController::class, 'profileStatistics'])->name('profile.statistics');
    });
});

Route::prefix('cms')->name('cms.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [CmsAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [CmsAuthController::class, 'login'])->name('login.post');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [CmsAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [CmsController::class, 'dashboard'])->name('dashboard');
        
        Route::resource('users', CmsUserController::class);
        Route::patch('/users/{user}/toggle-role', [CmsUserController::class, 'toggleRole'])->name('users.toggle-role');
        Route::get('/users-statistics', [CmsUserController::class, 'statistics'])->name('users.statistics');
        Route::patch('/users/{user}/role', [CmsUserController::class, 'updateRole'])->name('users.update-role');
        Route::patch('/users/{user}/status', [CmsUserController::class, 'updateStatus'])->name('users.update-status');
        Route::get('/users/{user}/tasks', [CmsUserController::class, 'userTasks'])->name('users.tasks');
        Route::get('/users/{user}/statistics', [CmsUserController::class, 'userStatistics'])->name('users.user-statistics');
        
        Route::get('/tasks', [CmsTaskController::class, 'index'])->name('tasks.index');
        Route::get('/tasks/create', [CmsTaskController::class, 'create'])->name('tasks.create');
        Route::post('/tasks', [CmsTaskController::class, 'store'])->name('tasks.store');
        Route::get('/tasks/{task}', [CmsTaskController::class, 'show'])->name('tasks.show');
        Route::get('/tasks/{task}/edit', [CmsTaskController::class, 'edit'])->name('tasks.edit');
        Route::put('/tasks/{task}', [CmsTaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}', [CmsTaskController::class, 'destroy'])->name('tasks.destroy');
        Route::patch('/tasks/{task}/status', [CmsTaskController::class, 'updateStatus'])->name('tasks.update-status');
        Route::get('/tasks-statistics', [CmsTaskController::class, 'statistics'])->name('tasks.statistics');
    });
});
