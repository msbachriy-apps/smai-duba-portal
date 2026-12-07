<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/cek-storage', function () {
    $path = storage_path('app/public/seeders');

    return response()->json([
        'base_path' => base_path(),
        'seeders_dir' => $path,
        'dir_exists' => is_dir($path),
        'files' => is_dir($path) ? scandir($path) : [],
    ]);
});

Route::get('/storage/{path}', function (string $path) {
    $basePath = realpath(storage_path('app/public'));
    $fullPath = realpath(storage_path('app/public/'.ltrim($path, '/')));

    if ($basePath === false || $fullPath === false || ! str_starts_with($fullPath, $basePath.DIRECTORY_SEPARATOR) || ! is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*');
Route::redirect('/', '/id');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

require __DIR__.'/admin.php';

Route::prefix('{locale}')
    ->where(['locale' => 'id|en|ar'])
    ->middleware('set.locale')
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
        Route::get('/program', [ProgramController::class, 'index'])->name('programs');
        Route::get('/prestasi', [AchievementController::class, 'index'])->name('achievements');
        Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
        Route::get('/jejak-alumni', [AlumniController::class, 'index'])->name('alumni.index');
        Route::post('/jejak-alumni', [AlumniController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('alumni.store');
        Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
        Route::post('/kontak/aspirasi', [ContactController::class, 'storeFeedback'])
            ->middleware('throttle:5,1')
            ->name('contact.feedback');
        Route::post('/kontak/survei', [ContactController::class, 'storeSurvey'])
            ->middleware('throttle:5,1')
            ->name('contact.survey');
    });
