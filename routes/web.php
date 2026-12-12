<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Manual Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected by Middleware)
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin.auth')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [CompanyProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [CompanyProfileController::class, 'update'])->name('profile.update');

        Route::get('/articles/report/pdf', [ArticleController::class, 'exportPdf'])->name('articles.pdf');
        Route::resource('articles', ArticleController::class)->except(['show']);

        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('galleries', GalleryController::class)->except(['show']);

        Route::get('/teachers/report/pdf', [AdminTeacherController::class, 'exportPdf'])->name('teachers.pdf');
        Route::resource('teachers', AdminTeacherController::class)->except(['show']);
    });
