<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [ApiController::class, 'register'])
    ->name('register');

Route::post('/login', [ApiController::class, 'login'])
    ->name('login');

Route::post('/logout', [ApiController::class, 'logout'])
    ->name('logout');
