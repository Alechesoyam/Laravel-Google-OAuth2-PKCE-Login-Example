<?php

use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/login/google/callback', [AuthController::class, 'handleGoogleCallback']);
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth.check');
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/phpinfo', function() { phpinfo(); });

