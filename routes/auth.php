<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/account-security/login', [LoginController::class, 'create'])->name('login');
    Route::post('/account-security/login', [LoginController::class, 'store'])->name('login.store');
});
