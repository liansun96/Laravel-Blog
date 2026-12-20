<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'index']);
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/detail/{id}', [ArticleController::class, 'detail']);

Route::middleware('auth')->group(function () {
    Route::get('/articles/add', [ArticleController::class, 'add']);
    Route::post('/articles/create', [ArticleController::class, 'create']);
    Route::get('/articles/delete/{id}', [ArticleController::class, 'delete']);
    Route::get('/comments/delete/{id}', [CommentController::class, 'delete']);
    Route::post('/comments/create', [CommentController::class, 'create']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
