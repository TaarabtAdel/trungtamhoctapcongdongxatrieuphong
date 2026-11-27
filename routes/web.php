<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Public\CoursePublicController;
use App\Http\Controllers\Public\DocumentPublicController;
use App\Http\Controllers\Public\EventPublicController;
use App\Http\Controllers\Public\ExemplaryPublicController;
use App\Http\Controllers\Public\FormPublicController;
use App\Http\Controllers\Public\GalleryPublicController;
use App\Http\Controllers\Public\HeritagePublicController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LibraryPublicController;
use App\Http\Controllers\Public\PagePublicController;
use App\Http\Controllers\Public\PageShowController;
use App\Http\Controllers\Public\PlanPublicController;
use App\Http\Controllers\Public\PostPublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [PagePublicController::class, 'about'])->name('about');
Route::get('/to-chuc-nhan-su', [PagePublicController::class, 'staff'])->name('staff.public');
Route::get('/tin-tuc', [PostPublicController::class, 'index'])->name('posts.index');
Route::get('/tin-tuc/{slug}', [PostPublicController::class, 'show'])->name('posts.show');
Route::get('/thong-bao', [PostPublicController::class, 'notices'])->name('notices.index');
Route::get('/thong-bao/{slug}', [PostPublicController::class, 'showNotice'])->name('notices.show');
Route::get('/khoa-hoc', [CoursePublicController::class, 'index'])->name('courses.index');
Route::get('/khoa-hoc/{course:slug}', [CoursePublicController::class, 'show'])->name('courses.show');
Route::get('/lich', [EventPublicController::class, 'index'])->name('events.index');
Route::get('/van-ban', [DocumentPublicController::class, 'index'])->name('documents.public');
Route::get('/van-ban/{document:slug}', [DocumentPublicController::class, 'show'])->name('documents.show');
Route::get('/thu-vien', [LibraryPublicController::class, 'index'])->name('library.public');
Route::get('/thu-vien/{libraryItem:slug}', [LibraryPublicController::class, 'show'])->name('library.show');
Route::get('/hinh-anh-video', [GalleryPublicController::class, 'index'])->name('gallery.public');
Route::get('/guong-hoc-tap', [ExemplaryPublicController::class, 'index'])->name('exemplary.public');
Route::get('/guong-hoc-tap/{exemplary:slug}', [ExemplaryPublicController::class, 'show'])->name('exemplary.show');
Route::get('/lich-su-dia-phuong', [HeritagePublicController::class, 'index'])->name('heritage.index');
Route::get('/lich-su-dia-phuong/{heritageSite}', [HeritagePublicController::class, 'show'])->name('heritage.show');
Route::get('/lien-he', [PagePublicController::class, 'contact'])->name('contact');
Route::get('/ke-hoach', [PlanPublicController::class, 'index'])->name('plan');
Route::get('/ke-hoach/{plan:slug}', [PlanPublicController::class, 'show'])->name('plan.show');
Route::get('/hoc-tap-suot-doi', [PagePublicController::class, 'lifelong'])->name('lifelong');
Route::get('/lien-ket', [PagePublicController::class, 'links'])->name('links');
Route::get('/trang/{page:slug}', [PageShowController::class, 'show'])->name('pages.show');

Route::get('/dang-ky', [FormPublicController::class, 'registerForm'])->name('register.form');
Route::post('/dang-ky', [FormPublicController::class, 'registerStore'])
    ->middleware('throttle:forms')
    ->name('register.store');
Route::get('/khao-sat', [FormPublicController::class, 'surveyForm'])->name('survey.form');
Route::post('/khao-sat', [FormPublicController::class, 'surveyStore'])
    ->middleware('throttle:forms')
    ->name('survey.store');
Route::get('/gop-y', [FormPublicController::class, 'feedbackForm'])->name('feedback.form');
Route::post('/gop-y', [FormPublicController::class, 'feedbackStore'])
    ->middleware('throttle:forms')
    ->name('feedback.store');

Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [LoginController::class, 'login'])->middleware('throttle:login');

    Route::get('/dang-ky-tai-khoan', [RegisterController::class, 'show'])->name('register.account');
    Route::post('/dang-ky-tai-khoan', [RegisterController::class, 'store'])
        ->middleware('throttle:forms')
        ->name('register.account.store');

    Route::get('/quen-mat-khau', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/quen-mat-khau', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:password-reset')
        ->name('password.email');
    Route::get('/dat-lai-mat-khau/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/dat-lai-mat-khau', [ResetPasswordController::class, 'reset'])
        ->middleware('throttle:password-reset')
        ->name('password.update');
});
Route::post('/dang-xuat', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Alias tương thích cũ
Route::redirect('/quan-tri/dang-nhap', '/dang-nhap')->name('admin.login');
Route::post('/quan-tri/dang-xuat', [LoginController::class, 'logout'])->middleware('auth')->name('admin.logout');
