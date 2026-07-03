<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)
    ->name('home');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::get('/registration', [AuthController::class, 'registration'])
        ->name('registration');

    Route::post('/login', [AuthController::class, 'auth'])
        ->name('auth');

    Route::post('/registration', [AuthController::class, 'register'])
        ->name('register');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::resource('links', LinkController::class)
    ->except(['edit', 'update']);

Route::get('/{code}', [LinkController::class, 'redirect'])
    ->name('links.redirect');
