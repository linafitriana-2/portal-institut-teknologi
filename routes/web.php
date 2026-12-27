<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PublicationController as AdminPublicationController;
use App\Http\Controllers\Admin\ResearcherController as AdminResearcherController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ResearcherController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [PostController::class, 'berita'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/pengumuman', [PostController::class, 'pengumuman'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PostController::class, 'show'])->name('announcements.show');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');

Route::get('/publikasi', [PublicationController::class, 'index'])->name('publications.index');
Route::get('/publikasi/{slug}', [PublicationController::class, 'show'])->name('publications.show');

Route::get('/peneliti', [ResearcherController::class, 'index'])->name('researchers.index');
Route::get('/peneliti/{id}', [ResearcherController::class, 'show'])->whereNumber('id')->name('researchers.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

// Alias URL lama placeholder login admin.
Route::redirect('/admin/login', '/login');

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Admin
|--------------------------------------------------------------------------
| admin  : akses penuh ke seluruh modul termasuk manajemen pengguna.
| editor : dashboard serta CRUD posts, researchers, dan publications saja.
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    // Konten publik: dapat dikelola admin maupun editor.
    Route::middleware('role:admin,editor')->group(function (): void {
        Route::resource('posts', AdminPostController::class)->except('show');
        Route::resource('researchers', AdminResearcherController::class)->except('show');
        Route::resource('publications', AdminPublicationController::class)->except('show');
    });

    // Modul khusus admin: editor akan menerima HTTP 403.
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('study-programs', AdminStudyProgramController::class)->except('show');
        Route::resource('facilities', AdminFacilityController::class)->except('show');
        Route::resource('users', AdminUserController::class)->except('show');
    });
});
