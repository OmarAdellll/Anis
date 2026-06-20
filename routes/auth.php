<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ShelterAuthController;

// ─── User Auth ─────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Shelter Auth ──────────────────────────────────────────────
Route::middleware('guest:shelter')->group(function () {
    Route::get('/shelter/login',    [ShelterAuthController::class, 'showLogin'])->name('shelter.login');
    Route::post('/shelter/login',   [ShelterAuthController::class, 'login']);
    Route::get('/shelter/register', [ShelterAuthController::class, 'showRegister'])->name('shelter.register');
    Route::post('/shelter/register',[ShelterAuthController::class, 'register']);
});

Route::post('/shelter/logout', [ShelterAuthController::class, 'logout'])
    ->name('shelter.logout')
    ->middleware('auth:shelter');


// Social Auth
Route::get('/auth/google',          [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
Route::get('/auth/facebook',          [AuthController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('/auth/facebook/callback', [AuthController::class, 'handleFacebookCallback']);