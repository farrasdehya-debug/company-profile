<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// Menu 1: Beranda (Home)
Route::get('/', [PageController::class, 'home'])->name('home');

// Menu 2: Tentang Kami (About)
Route::get('/about', [PageController::class, 'about'])->name('about');

// Menu 3: Direktori Guru (Object Utama Tugas)
Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');

// Menu 4: Kontak (Contact)
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
