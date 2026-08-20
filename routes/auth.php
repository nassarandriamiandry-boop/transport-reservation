<?php


use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;



Route::get('/login', [LoginController::class, 'login'])
      ->name('login');

Route::post('/login', [LoginController::class, 'loginForm'])
      ->name('loginForm');

Route::post('/logout', [LoginController::class, 'logout'])
      ->name('logout');

Route::get('/register', [RegisterController::class, 'register'])
      ->name('register');

Route::post('/register', [RegisterController::class, 'registerForm'])
      ->name('registerForm');
