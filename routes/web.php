<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\ForumCategoryController as AdminForumCategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LearningPathController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CourseController::class, 'landing'])->name('index');

Route::get('/beranda', [HomeController::class, 'index'])->middleware('auth')->name('home.index');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/courses');
    Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [AdminCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [AdminCourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');

    Route::get('/forum', [AdminForumCategoryController::class, 'index'])->name('forum.index');
    Route::post('/forum', [AdminForumCategoryController::class, 'store'])->name('forum.store');
});

Route::get('/kursus-saya', [CourseController::class, 'index'])->name('courses.index');

Route::get('/kelas', [CourseController::class, 'catalog'])->name('kelas.index');

Route::get('/kelas/{course}', [CourseController::class, 'detail'])->name('kelas.show');

Route::get('/learning-path', [LearningPathController::class, 'index'])->name('learning-paths.index');

Route::prefix('kursus/{course}')->name('courses.')->group(function () {
    Route::get('/', [CourseController::class, 'show'])->name('show');
    Route::get('/module/{module}', [CourseController::class, 'module'])->name('modules.show');
    Route::get('/materi/{lesson}', [CourseController::class, 'lesson'])->name('lessons.show');
    Route::get('/kuis/{quiz}', [CourseController::class, 'quiz'])->name('quizzes.show');
    Route::get('/kuis/{quiz}/kerjakan', [CourseController::class, 'quizAttempt'])->name('quizzes.attempt');
});

Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');

Route::get('/akun', [AccountController::class, 'show'])->name('account.show');

Route::get('/pengaturan', [SettingController::class, 'show'])->name('settings.show');

Route::prefix('forum')->name('forum.')->group(function () {
    Route::get('/', [ForumController::class, 'index'])->name('index');
    Route::get('/{slug}', [ForumController::class, 'category'])->name('category');
    Route::get('/{slug}/{thread}', [ForumController::class, 'thread'])->name('thread');
});

Route::middleware('auth')->name('home.')->prefix('home')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('up');
});


require __DIR__ . '/auth.php';
