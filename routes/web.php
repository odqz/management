<?php

use App\Http\Controllers\Auth\AuthController;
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
    Route::get('/', function () { return view('welcome'); });

    // Log out a user
    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');
});