<?php

use App\Http\Controllers\Admin\AchievementController as AdminAchievementController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AlumniTracerController as AdminAlumniTracerController;
use App\Http\Controllers\Admin\ArticleCategoryController as AdminArticleCategoryController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\SchoolProfileController as AdminSchoolProfileController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\SurveyController as AdminSurveyController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WebsiteSettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');

    Route::middleware(['auth', 'role:super_admin,operator_tu,humas,layanan'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Pengaturan Halaman & Identitas + Data Master Sekolah
        Route::middleware('role:super_admin,operator_tu')->group(function () {
            Route::get('/settings', [WebsiteSettingsController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [WebsiteSettingsController::class, 'update'])->name('settings.update');

            Route::get('/school-profiles', [AdminSchoolProfileController::class, 'edit'])->name('school-profiles.edit');
            Route::put('/school-profiles', [AdminSchoolProfileController::class, 'update'])->name('school-profiles.update');

            Route::resource('staff', AdminStaffController::class)->except(['show']);
            Route::resource('facilities', AdminFacilityController::class)->except(['show']);
            Route::resource('programs', AdminProgramController::class)->except(['show']);
        });

        // Publikasi & Prestasi
        Route::middleware('role:super_admin,operator_tu,humas')->group(function () {
            Route::resource('achievements', AdminAchievementController::class)->except(['show']);
            Route::resource('articles', AdminArticleController::class)->except(['show']);
            Route::resource('article-categories', AdminArticleCategoryController::class)->except(['show']);
        });

        // Layanan Publik & Alumni
        Route::middleware('role:super_admin,operator_tu,layanan')->group(function () {
            Route::post('/alumni-tracers/bulk-approve', [AdminAlumniTracerController::class, 'bulkApprove'])->name('alumni-tracers.bulk-approve');
            Route::patch('/alumni-tracers/{alumni_tracer}/toggle-approve', [AdminAlumniTracerController::class, 'toggleApprove'])->name('alumni-tracers.toggle-approve');
            Route::resource('alumni-tracers', AdminAlumniTracerController::class)->except(['show']);

            Route::resource('faqs', AdminFaqController::class)->except(['show']);

            Route::patch('/feedback/{feedback}/quick-status', [AdminFeedbackController::class, 'quickStatus'])->name('feedback.quick-status');
            Route::resource('feedback', AdminFeedbackController::class)->only(['index', 'show', 'update', 'destroy']);

            Route::resource('surveys', AdminSurveyController::class)->only(['index', 'destroy']);
        });

        // Manajemen Sistem (Khusus Super Admin)
        Route::middleware('role:super_admin')->group(function () {
            Route::resource('users', AdminUserController::class)->except(['show']);
        });
    });
});
