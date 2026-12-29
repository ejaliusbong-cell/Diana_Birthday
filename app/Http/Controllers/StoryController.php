<?php

namespace App\Http\Controllers;

use App\Enums\StoryPage;
use App\Models\MediaAsset;
use App\Models\TimelineEvent;
use App\Support\StoryJourney;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoryController extends Controller
{
    public function opening(StoryJourney $journey): View
    {
        return $this->show($journey, StoryPage::Opening);
    }

    public function show(StoryJourney $journey, StoryPage $page): View
    {
        abort_unless($journey->canVisit($page), 403, 'Buka halaman sebelumnya terlebih dahulu.');
        $media = collect();
        $timeline = collect();

        if ($page === StoryPage::Appreciation) {
            $timeline = TimelineEvent::published()->with('media')->orderBy('occurred_on')->orderBy('id')->get();
        }
        if ($page === StoryPage::Memories || $page === StoryPage::Gift) {
            $kinds = $page === StoryPage::Memories ? ['video'] : ['photo', 'ring'];
            $media = MediaAsset::published()->whereIn('kind', $kinds)->orderBy('sort_order')->orderBy('id')->get();
        }

        $albumPath = storage_path('app/private/story/album.json');
        $album = $page === StoryPage::Memories && is_file($albumPath) ? json_decode(file_get_contents($albumPath), true) : null;

        return view('story.'.$page->value, [
            'page' => $page,
            'pages' => StoryPage::cases(),
            'visited' => $journey->visited(),
            'next' => $page->next(),
            'identity' => config('story.identity'),
            'messages' => config('story.messages'),
            'media' => $media,
            'timeline' => $timeline,
            'album' => $album,
        ]);
    }

    public function restart(Request $request, StoryJourney $journey): RedirectResponse|JsonResponse
    {
        $journey->restart();

        return $request->expectsJson()
            ? response()->json(['url' => StoryPage::Opening->url()])
            : redirect()->route('story.opening');
    }

    public function advance(Request $request, StoryJourney $journey, StoryPage $page): RedirectResponse|JsonResponse
    {
        if ($page === StoryPage::Opening) {
            $code = $request->input('passcode');
            $valid = is_string($code) && preg_match('/^[0-9]{6}$/D', $code)
                && collect(config('story.opening_passcode_hashes'))->contains(
                    fn (string $hash): bool => password_verify($code, $hash)
                );
            abort_unless($valid, 422, 'Kodenya belum tepat. Coba lagi, Ra.');
        }

        $next = $journey->advance($page);

        return $request->expectsJson()
            ? response()->json(['next' => $next->value, 'url' => $next->url(), 'visited' => $journey->visited()])
            : redirect()->to($next->url());
    }
}
