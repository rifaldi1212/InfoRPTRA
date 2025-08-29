<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/{slug}', [ArticleController::class, 'category'])->name('article.category');
Route::get('/article/{slug}', [ArticleController::class, 'show'])->name('article.show');
