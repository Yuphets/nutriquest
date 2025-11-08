<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Simple authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes - using Livewire components directly
Route::middleware(['auth'])->group(function () {
    Route::get('/', \App\Http\Livewire\Dashboard::class)->name('dashboard');
    Route::get('/workouts', \App\Http\Livewire\WorkoutTracker::class)->name('workouts');
    Route::get('/meals', \App\Http\Livewire\MealTracker::class)->name('meals');
    Route::get('/progress', \App\Http\Livewire\ProgressTracker::class)->name('progress');
});
