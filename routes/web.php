<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('index');

Route::name('home.')->prefix('home')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('up');
});


require __DIR__ . '/auth.php';
