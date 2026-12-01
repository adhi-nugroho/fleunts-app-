<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/account-security/login', [LoginController::class, 'create'])->name('login');
    Route::post('/account-security/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/account-security/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/account-security/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');

    Route::get('/account-security/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/account-security/reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
});
