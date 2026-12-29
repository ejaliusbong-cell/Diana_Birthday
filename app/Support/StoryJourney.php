<?php

namespace App\Support;

use App\Enums\StoryPage;
use Illuminate\Contracts\Session\Session;

class StoryJourney
{
    public function __construct(private Session $session) {}

    /** @return list<string> */
    public function visited(): array
    {
        return $this->session->get('story.visited', [StoryPage::Opening->value]);
    }

    public function canVisit(StoryPage $page): bool
    {
        return in_array($page->value, $this->visited(), true);
    }

    public function restart(): void
    {
        abort_unless($this->canVisit(StoryPage::ThankYou), 403);
        $this->session->forget('story.visited');
    }

    public function advance(StoryPage $from): StoryPage
    {
        abort_unless($this->canVisit($from), 403);
        $next = $from->next();
        abort_if($next === null, 422, 'Cerita sudah mencapai halaman penutup.');
        $this->session->put('story.visited', array_values(array_unique([...$this->visited(), $next->value])));

        return $next;
    }
}
