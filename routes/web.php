<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WriterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;


// === HALAMAN ABOUT US ===
Route::get('/aboutus', function () {
    return view('page.aboutus');
})->name('aboutus');

// === HALAMAN TESTING (optional, bisa dihapus nanti) ===
Route::get('/hello', function () {
    echo 'Hello, World!';
});

Route::get('/header' , function () {
    return view('welcome');
});

Route::get('/', [SubjectController::class, 'home'])->name('home');
Route::get('/home', [SubjectController::class, 'home'])->name('home');


Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
Route::get('/subjects/{slug}', [SubjectController::class, 'show'])->name('subjects.show');

Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'index')->name('categories.index');
    Route::get('/categories/{slug}', 'show')->name('categories.show'); // <- nama & path ini yg dipakai
});

Route::get('/writers', [WriterController::class, 'index'])->name('writers.index');
Route::get('/writer/{id}', [WriterController::class, 'show'])->name('writers.show');
