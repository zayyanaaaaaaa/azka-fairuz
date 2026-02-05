<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pelajari-lebih-lanjut', function () {
    return view('learn-more');
})->name('learn-more');

Route::get('/galeri', function () {
    return view('gallery-list');
})->name('gallery.list');

Route::get('/berita', function () {
    return view('news-list');
})->name('news.list');

Route::get('/berita/{id}/{slug}', function ($id, $slug) {
    $news = \App\Models\News::findOrFail($id);
    return view('news-detail', ['news' => $news]);
})->name('news.detail');

Route::get('/{jenjang}', [HomeController::class, 'showJenjang'])->name('education-level.show');

Route::get('/education-level/{educationLevel}', [HomeController::class, 'showEducationLevel'])->name('education-level.detail');

Route::get('/welcome', function () {
    return view('welcome');
});

// Admin Auth Routes
Route::post('/admin/login', [LoginController::class, 'store'])->middleware(['guest']);


