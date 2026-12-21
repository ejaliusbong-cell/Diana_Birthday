<?php

use App\Enums\StoryPage;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\StoryController;
use App\Support\StoryJourney;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoryController::class, 'opening'])->name('story.opening');
Route::get('/story/{page}', [StoryController::class, 'show'])->name('story.show');
Route::post('/story/{page}/advance', [StoryController::class, 'advance'])
    ->block(10, 10)->name('story.advance');
Route::get('/media/{media:slug}', MediaController::class)->name('story.media');

Route::get('/album/photo-sheet', function (StoryJourney $journey) {
    abort_unless($journey->canVisit(StoryPage::Memories), 403);
    $path = storage_path('app/private/story/album.webp');
    abort_unless(is_file($path), 404);

    return response()->file($path, ['Content-Type' => 'image/webp', 'Cache-Control' => 'private, no-store']);
})->name('story.album');

Route::get('/flowers/lily-film', function () {
    return response()->file(public_path('assets/flowers/lily.mp4'), ['Content-Type' => 'video/mp4']);
})->name('story.lily-film');
