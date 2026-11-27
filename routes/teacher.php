<?php

use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\ClassController;
use App\Http\Controllers\Teacher\CourseController;
use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\ScheduleController;
use App\Http\Controllers\Teacher\StatisticsController;
use App\Http\Controllers\Teacher\StudentController;
use Illuminate\Support\Facades\Route;

Route::prefix('giao-vien')->name('teacher.')->middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('lich-hoc', [ScheduleController::class, 'index'])->name('schedule');
    Route::get('lop-hoc', [ClassController::class, 'index'])->name('classes.index');
    Route::get('lop-hoc/{class}', [ClassController::class, 'show'])->name('classes.show');
    Route::get('diem-danh', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('diem-danh/{session}', [AttendanceController::class, 'edit'])->name('attendance.edit');
    Route::put('diem-danh/{session}', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::get('hoc-vien', [StudentController::class, 'index'])->name('students.index');
    Route::get('khoa-hoc', [CourseController::class, 'index'])->name('courses.index');
    Route::get('khoa-hoc/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('khoa-hoc/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::get('thong-ke', [StatisticsController::class, 'index'])->name('statistics');
});
