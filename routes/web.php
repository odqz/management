<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PictureController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Define the routes that can only be accessed by guests
Route::middleware('guest')->group(function () {
    // Guest can create an account
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    // Log users in
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () { return view('dashboard'); })->name('dashboard');
    
    // Routes for projects pages
    Route::resource('/projects', ProjectController::class)->except(['create', 'edit'])->name('projects', ProjectController::class);
    
    // Routes for tasks pages
    Route::resource('/tasks', TaskController::class)->except(['create', 'edit'])->name('tasks', TaskController::class);
    // For projects show page, moves tasks between categories
    Route::patch('/tasks/{task_id}/update-status-back', [TaskController::class, 'updateStatusBack'])->name('tasks.update-status-back');
    Route::patch('/tasks/{task_id}/update-status-forward', [TaskController::class, 'updateStatusForward'])->name('tasks.update-status-forward');
    
    // Routes for teams pages
    Route::resource('/teams', PositionController::class)->name('teams', PositionController::class);
    
    // Routes for pictures pages
    Route::resource('/pictures', PictureController::class)->name('pictures', PictureController::class);

    // Log out a user
    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');
});