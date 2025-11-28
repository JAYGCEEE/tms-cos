<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserTaskController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// User Routes (for viewing assigned tasks)
Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function () {
    Route::get('tasks', [UserTaskController::class, 'index'])->name('tasks.index');
    Route::get('tasks/{task}', [UserTaskController::class, 'show'])->name('tasks.show');
    Route::patch('tasks/{task}/status', [UserTaskController::class, 'updateStatus'])->name('tasks.update-status');
});

// Admin routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
    Route::patch('users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assign-role');
    
    Route::resource('tasks', TaskController::class);
    Route::patch('tasks/{task}/assign', [TaskController::class, 'assign'])->name('tasks.assign');
});

require __DIR__.'/settings.php';
