<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JwtAuthController;

Route::get('/index', function () {
    return view('index');
});



Route::get('/register', function () {
    return view('register');
});

Route::post('/register-submit', [RegisterController::class, 'submit'])->name('register.submit');



Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout']);

// Dashboards
Route::get('/admin/dashboard', function () {
    return view('dashboard.admin');
});

Route::get('/user/dashboard', function () {
    return view('dashboard.user');
});


Route::post('/login', [JwtAuthController::class, 'login']);
Route::middleware('auth:api')->get('/me', [JwtAuthController::class, 'me']);
Route::post('/logout', [JwtAuthController::class, 'logout']);
