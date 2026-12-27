<?php

use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ResearcherController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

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

// Placeholder sementara untuk tombol Login Admin sebelum panel admin dibangun pada tahap backend.
Route::view('/admin/login', 'admin.login')->name('login');
