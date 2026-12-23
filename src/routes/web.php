<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HelloWorldController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');
