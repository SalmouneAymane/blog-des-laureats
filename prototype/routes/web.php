<?php

use App\Http\Controllers\HelloWorldController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SommeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme/{x}/{y}', [SommeController::class, 'show'])->name('somme');

Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');
