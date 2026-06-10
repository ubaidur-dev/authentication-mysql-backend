<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Guest Routes (Bina login waale users ke liye)
Route::get('/', [AuthController::class, 'showLogin']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'handleLogin']);

Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'handleSignup']);

Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('forgot');
Route::post('/forgot-password', [AuthController::class, 'handleForgot']);

Route::middleware(['auth'])->group(function () {
    
    Route::get('/student/dashboard', function () {
        return "<h1>Welcome to Student Dashboard</h1><p>Hello " . auth()->user()->name . "!</p><br><a href='/logout'>Logout</a>";
    })->name('student.dashboard');

    Route::get('/admin/dashboard', function () {
        return "<h1>Welcome to Admin Dashboard</h1><p>Hello " . auth()->user()->name . "!</p><br><a href='/logout'>Logout</a>";
    })->name('admin.dashboard');

    Route::get('/logout', [AuthController::class, 'handleLogout'])->name('logout');
});