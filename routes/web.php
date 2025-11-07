<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

// Halaman utama (daftar berita)
Route::get('/', [NewsController::class, 'index'])->name('news.index');

// Halaman detail berita berdasarkan ID
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

// Route untuk menambah komentar di berita tertentu
Route::post('/news/{news}/comment', [NewsController::class, 'addComment'])->name('news.addComment');
