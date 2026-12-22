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
    
    Route::resource('/projects', ProjectController::class)->except(['create', 'edit'])->name('projects', ProjectController::class);
    Route::resource('/tasks', TaskController::class)->except(['create', 'edit'])->name('tasks', TaskController::class);
    Route::resource('/teams', PositionController::class)->name('teams', PositionController::class);
    Route::resource('/pictures', PictureController::class)->name('pictures', PictureController::class);

    // Log out a user
    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');
});