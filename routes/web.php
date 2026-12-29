<?php

use App\Enums\StoryPage;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\StoryController;
use App\Support\StoryJourney;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoryController::class, 'opening'])->name('story.opening');
Route::post('/story/restart', [StoryController::class, 'restart'])
    ->block(10, 10)->name('story.restart');
Route::get('/story/{page}', [StoryController::class, 'show'])->name('story.show');
Route::post('/story/{page}/advance', [StoryController::class, 'advance'])
    ->block(10, 10)->name('story.advance');
Route::get('/media/{media:slug}', MediaController::class)->name('story.media');

Route::get('/soundtrack', function () {
    $path = config('story.music_path');
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'audio/mpeg',
    ])->setPrivate()->setMaxAge(3600);
})->name('story.music');

Route::get('/portrait/diana', function (StoryJourney $journey) {
    abort_unless($journey->canVisit(StoryPage::Appreciation), 403);
    $path = config('story.media_source_root').'/spesial_asset/IMG-20260708-WA0016.jpg_dde2db43.jpg';
    abort_unless(is_file($path), 404);

    return response()->file($path, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, max-age=3600']);
})->name('story.portrait');

Route::get('/portrait/closing', function (StoryJourney $journey) {
    abort_unless($journey->canVisit(StoryPage::ThankYou), 403);
    $path = config('story.media_source_root').'/spesial_asset/20260608_191456.jpg_9a81c155.jpg';
    abort_unless(is_file($path), 404);

    return response()->file($path, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, no-store']);
})->name('story.closing-photo');

Route::get('/album/photo-sheet', function (StoryJourney $journey) {
    abort_unless($journey->canVisit(StoryPage::Memories), 403);
    $path = storage_path('app/private/story/album.webp');
    abort_unless(is_file($path), 404);

    return response()->file($path, ['Content-Type' => 'image/webp', 'Cache-Control' => 'private, no-store']);
})->name('story.album');

Route::get('/flowers/lily-film', function () {
    return response()->file(public_path('assets/flowers/lily.mp4'), ['Content-Type' => 'video/mp4']);
})->name('story.lily-film');
