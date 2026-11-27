<?php

use App\Http\Controllers\Admin\ClassRoomController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseTaxonomyController;
use App\Http\Controllers\Admin\ProgramGroupController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ExemplaryController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HeritageController;
use App\Http\Controllers\Admin\LibraryCategoryController;
use App\Http\Controllers\Admin\LibraryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PostCategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\StudyPlanController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\MailTestController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SurveyController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('quan-tri')->name('admin.')->middleware(['auth', 'role:admin,reviewer', 'admin.permission'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Tin tức / Thông báo tách riêng (cùng Post model, lọc theo kind)
    Route::get('tin-tuc', [PostController::class, 'index'])->defaults('kind', 'tin-tuc')->name('news.index');
    Route::get('tin-tuc/create', [PostController::class, 'create'])->defaults('kind', 'tin-tuc')->name('news.create');
    Route::get('thong-bao', [PostController::class, 'index'])->defaults('kind', 'thong-bao')->name('notices.index');
    Route::get('thong-bao/create', [PostController::class, 'create'])->defaults('kind', 'thong-bao')->name('notices.create');

    Route::resource('posts', PostController::class)->except(['show', 'index', 'create']);
    Route::get('posts', fn () => redirect()->route('admin.news.index'))->name('posts.index');
    Route::get('posts/create', fn () => redirect()->route('admin.news.create'))->name('posts.create');
    Route::post('posts/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');
    Route::delete('posts/{id}/force', [PostController::class, 'forceDestroy'])->name('posts.force-destroy');
    Route::post('posts/{post}/submit', [PostController::class, 'submitReview'])->name('posts.submit');
    Route::post('posts/{post}/approve', [PostController::class, 'approve'])->name('posts.approve');
    Route::post('posts/{post}/reject', [PostController::class, 'reject'])->name('posts.reject');

    Route::resource('post-categories', PostCategoryController::class)->except(['show']);
    Route::post('post-categories/{id}/restore', [PostCategoryController::class, 'restore'])->name('post-categories.restore');
    Route::delete('post-categories/{id}/force', [PostCategoryController::class, 'forceDestroy'])->name('post-categories.force-destroy');

    Route::resource('pages', PageController::class)->except(['show']);
    Route::post('pages/{id}/restore', [PageController::class, 'restore'])->name('pages.restore');
    Route::delete('pages/{id}/force', [PageController::class, 'forceDestroy'])->name('pages.force-destroy');

    Route::resource('heritage', HeritageController::class)->except(['show'])->parameters(['heritage' => 'heritageSite']);
    Route::post('heritage/{id}/restore', [HeritageController::class, 'restore'])->name('heritage.restore');
    Route::delete('heritage/{id}/force', [HeritageController::class, 'forceDestroy'])->name('heritage.force-destroy');

    Route::resource('courses', CourseController::class)->except(['show']);
    Route::post('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');
    Route::delete('courses/{id}/force', [CourseController::class, 'forceDestroy'])->name('courses.force-destroy');

    Route::resource('course-taxonomies', CourseTaxonomyController::class)->except(['show']);
    Route::post('course-taxonomies/{id}/restore', [CourseTaxonomyController::class, 'restore'])->name('course-taxonomies.restore');
    Route::delete('course-taxonomies/{id}/force', [CourseTaxonomyController::class, 'forceDestroy'])->name('course-taxonomies.force-destroy');

    Route::resource('program-groups', ProgramGroupController::class)->except(['show']);

    Route::resource('classes', ClassRoomController::class)->except(['show']);
    Route::post('classes/{id}/restore', [ClassRoomController::class, 'restore'])->name('classes.restore');
    Route::delete('classes/{id}/force', [ClassRoomController::class, 'forceDestroy'])->name('classes.force-destroy');
    Route::post('classes/{class}/students', [ClassRoomController::class, 'addStudents'])->name('classes.students.add');
    Route::delete('classes/{class}/students/{student}', [ClassRoomController::class, 'removeStudent'])->name('classes.students.remove');

    Route::resource('sessions', SessionController::class)->except(['show']);
    Route::post('sessions/{id}/restore', [SessionController::class, 'restore'])->name('sessions.restore');
    Route::delete('sessions/{id}/force', [SessionController::class, 'forceDestroy'])->name('sessions.force-destroy');

    Route::resource('teachers', TeacherController::class)->except(['show']);
    Route::post('teachers/{id}/restore', [TeacherController::class, 'restore'])->name('teachers.restore');
    Route::delete('teachers/{id}/force', [TeacherController::class, 'forceDestroy'])->name('teachers.force-destroy');

    Route::resource('students', StudentController::class)->except(['show']);
    Route::post('students/{id}/restore', [StudentController::class, 'restore'])->name('students.restore');
    Route::delete('students/{id}/force', [StudentController::class, 'forceDestroy'])->name('students.force-destroy');

    Route::resource('staff', StaffController::class)->except(['show']);
    Route::post('staff/{id}/restore', [StaffController::class, 'restore'])->name('staff.restore');
    Route::delete('staff/{id}/force', [StaffController::class, 'forceDestroy'])->name('staff.force-destroy');

    Route::resource('documents', DocumentController::class)->except(['show']);
    Route::post('documents/{id}/restore', [DocumentController::class, 'restore'])->name('documents.restore');
    Route::delete('documents/{id}/force', [DocumentController::class, 'forceDestroy'])->name('documents.force-destroy');

    Route::resource('plans', StudyPlanController::class)->except(['show']);
    Route::post('plans/{id}/restore', [StudyPlanController::class, 'restore'])->name('plans.restore');
    Route::delete('plans/{id}/force', [StudyPlanController::class, 'forceDestroy'])->name('plans.force-destroy');

    Route::resource('library', LibraryController::class)->except(['show']);
    Route::post('library/{id}/restore', [LibraryController::class, 'restore'])->name('library.restore');
    Route::delete('library/{id}/force', [LibraryController::class, 'forceDestroy'])->name('library.force-destroy');

    Route::resource('library-categories', LibraryCategoryController::class)->except(['show']);
    Route::post('library-categories/{id}/restore', [LibraryCategoryController::class, 'restore'])->name('library-categories.restore');
    Route::delete('library-categories/{id}/force', [LibraryCategoryController::class, 'forceDestroy'])->name('library-categories.force-destroy');

    Route::resource('events', EventController::class)->except(['show']);
    Route::post('events/{id}/restore', [EventController::class, 'restore'])->name('events.restore');
    Route::delete('events/{id}/force', [EventController::class, 'forceDestroy'])->name('events.force-destroy');

    Route::resource('gallery', GalleryController::class)->except(['show']);
    Route::post('gallery/{id}/restore', [GalleryController::class, 'restore'])->name('gallery.restore');
    Route::delete('gallery/{id}/force', [GalleryController::class, 'forceDestroy'])->name('gallery.force-destroy');

    Route::resource('exemplary', ExemplaryController::class)->except(['show']);
    Route::post('exemplary/{id}/restore', [ExemplaryController::class, 'restore'])->name('exemplary.restore');
    Route::delete('exemplary/{id}/force', [ExemplaryController::class, 'forceDestroy'])->name('exemplary.force-destroy');

    Route::resource('users', UserController::class)->except(['show']);
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::delete('users/{id}/force', [UserController::class, 'forceDestroy'])->name('users.force-destroy');

    Route::get('registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('registrations/{registration}/edit', [RegistrationController::class, 'edit'])->name('registrations.edit');
    Route::put('registrations/{registration}', [RegistrationController::class, 'update'])->name('registrations.update');
    Route::post('registrations/{registration}/enroll', [RegistrationController::class, 'enroll'])->name('registrations.enroll');
    Route::delete('registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
    Route::post('registrations/{id}/restore', [RegistrationController::class, 'restore'])->name('registrations.restore');
    Route::delete('registrations/{id}/force', [RegistrationController::class, 'forceDestroy'])->name('registrations.force-destroy');

    Route::get('surveys', [SurveyController::class, 'index'])->name('surveys.index');
    Route::delete('surveys/{survey}', [SurveyController::class, 'destroy'])->name('surveys.destroy');
    Route::post('surveys/{id}/restore', [SurveyController::class, 'restore'])->name('surveys.restore');
    Route::delete('surveys/{id}/force', [SurveyController::class, 'forceDestroy'])->name('surveys.force-destroy');

    Route::get('feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::get('feedback/{feedback}/edit', [FeedbackController::class, 'edit'])->name('feedback.edit');
    Route::put('feedback/{feedback}', [FeedbackController::class, 'update'])->name('feedback.update');
    Route::delete('feedback/{feedback}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');
    Route::post('feedback/{id}/restore', [FeedbackController::class, 'restore'])->name('feedback.restore');
    Route::delete('feedback/{id}/force', [FeedbackController::class, 'forceDestroy'])->name('feedback.force-destroy');

    Route::get('thong-ke', [StatisticsController::class, 'index'])->name('statistics.index');
    Route::get('cau-hinh', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('cau-hinh', [SettingController::class, 'update'])->name('settings.update');
    Route::post('cau-hinh/gui-thu-thu', MailTestController::class)->name('settings.mail-test');
});

// Chỉ admin: backup CSDL + ma trận phân quyền
Route::prefix('quan-tri')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('phan-quyen', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('phan-quyen', [PermissionController::class, 'update'])->name('permissions.update');

    Route::get('backup', [BackupController::class, 'index'])->name('backups.index');
    Route::post('backup', [BackupController::class, 'store'])->name('backups.store');
    Route::get('backup/{file}/tai-ve', [BackupController::class, 'download'])->name('backups.download');
    Route::delete('backup/{file}', [BackupController::class, 'destroy'])->name('backups.destroy');
});
