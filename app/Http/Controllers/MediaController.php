<?php

namespace App\Http\Controllers;

use App\Enums\StoryPage;
use App\Models\MediaAsset;
use App\Models\TimelineEvent;
use App\Support\StoryJourney;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    public function __invoke(MediaAsset $media, StoryJourney $journey): BinaryFileResponse
    {
        abort_unless($media->is_published && $media->path, 404);
        abort_unless(preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\.(jpg|jpeg|png|webp|mp4)\z/i', $media->path), 404);
        $page = $media->kind === 'video' ? StoryPage::Memories : StoryPage::Gift;
        $timelineAccess = $media->kind !== 'video'
            && $journey->canVisit(StoryPage::Appreciation)
            && $media->kind === 'photo'
            && TimelineEvent::published()->where('media_asset_id', $media->id)->exists();
        abort_unless($timelineAccess || $journey->canVisit($page), 403);

        $disk = Storage::disk('story');
        $root = realpath($disk->path(''));
        $path = realpath($disk->path($media->path));
        abort_unless($root && $path && is_file($path) && str_starts_with($path, $root.DIRECTORY_SEPARATOR), 404);
        $allowed = $media->kind === 'video' ? ['video/mp4'] : ['image/jpeg', 'image/png', 'image/webp'];
        abort_unless(in_array($media->mime_type, $allowed, true), 404);

        // Prefer an optional fast-start H.264 copy until the original is replaced.
        if ($media->kind === 'video') {
            $web = realpath($disk->path('web/'.$media->path));
            if ($web && str_starts_with($web, $root.DIRECTORY_SEPARATOR) && is_file($web) && filemtime($web) >= filemtime($path)) {
                $path = $web;
            }
        }

        return response()->file($path, [
            'Content-Type' => $media->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ])->setPrivate();
    }
}
