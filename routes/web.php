<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController; // Pastikan ini ada
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- ROUTE USER / LANDING PAGE ---
// Ini akan memanggil function 'index' di LandingController
Route::get('/', [LandingController::class, 'index'])->name('landing');


// --- ROUTE LOGIN & AUTH ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('filament.admin.auth.logout');


// --- ROUTE GOOGLE LOGIN ---
// (Pastikan Anda menggunakan salah satu Controller yang konsisten untuk Google, 
// di code Anda ada GoogleController dan AuthController. Ini saya biarkan sesuai code Anda)
Route::get('login/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('login/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

// --- ROUTE PAYMENT ---
Route::post('/payment/snap-token', [PaymentController::class, 'getSnapToken']);
Route::post('/payment/token', [PaymentController::class, 'token']);
