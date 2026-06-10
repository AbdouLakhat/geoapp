<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LieuxController;
use App\Http\Controllers\TypeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('lieux', LieuxController::class);
    Route::resource('type', TypeController::class);
    Route::get('/type/{id}/lieux', [TypeController::class, 'lieux'])->name('type.lieupartype');;
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/search', [ArticleController::class, 'search'])->name('articles.search');
});




require __DIR__.'/auth.php';
