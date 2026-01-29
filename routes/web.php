<?php

use App\Http\Controllers\V1\Web\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'showHome'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [UserController::class, 'showLoginForm'])->name('login');
    
    Route::get('register', [UserController::class, 'showRegisterForm'])->name('register');

    Route::post('/register', [UserController::class, 'register'])
        ->middleware('throttle:10,1'); // 10 tentativas por minuto (evita spam)

    Route::post('/login', [UserController::class, 'login'])
        ->middleware('throttle:10,1'); // 10 tentativas por minuto (evita brute force)
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});