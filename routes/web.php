<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('/kursus-saya', [CourseController::class, 'index'])->name('courses.index');

Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');

Route::get('/akun', [AccountController::class, 'show'])->name('account.show');

Route::get('/pengaturan', [SettingController::class, 'show'])->name('settings.show');

Route::prefix('forum')->name('forum.')->group(function () {
    Route::get('/', [ForumController::class, 'index'])->name('index');
    Route::get('/{slug}', [ForumController::class, 'category'])->name('category');
    Route::get('/{slug}/{thread}', [ForumController::class, 'thread'])->name('thread');
});

Route::name('home.')->prefix('home')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('up');
});


require __DIR__ . '/auth.php';
