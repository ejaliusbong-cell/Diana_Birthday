<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoryController::class, 'opening'])->name('story.opening');
Route::get('/story/{page}', [StoryController::class, 'show'])->name('story.show');
Route::post('/story/{page}/advance', [StoryController::class, 'advance'])
    ->block(10, 10)->name('story.advance');
Route::get('/media/{media:slug}', MediaController::class)->name('story.media');
