<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisteredController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function() {
  Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
  Route::post('/login', [AuthController::class, 'login']);

  Route::get('/register', [RegisteredController::class, 'showRegistrationForm'])->name('register');
  Route::post('/register', [RegisteredController::class, 'register']);

  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});