<?php

use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\LearnController;
use App\Http\Controllers\Student\LearningController;
use App\Http\Controllers\Student\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::prefix('hoc-vien')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('hoc-tap', [LearningController::class, 'index'])->name('learning');
    Route::get('lich-hoc', [ScheduleController::class, 'index'])->name('schedule');
});

// Xem bài: công khai hoặc cần đăng nhập tùy course.access (gate trong controller)
Route::get('/hoc/{course:slug}/{lesson?}', [LearnController::class, 'show'])->name('student.learn');
Route::post('/hoc/{course:slug}/{lesson}/complete', [LearnController::class, 'complete'])
    ->middleware(['auth', 'role:student'])
    ->name('student.learn.complete');
