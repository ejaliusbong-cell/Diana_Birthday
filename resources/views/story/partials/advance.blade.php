<form method="POST" action="{{ route('story.advance', $page->value) }}" data-story-advance="{{ $next->value }}" class="advance-form">
    @csrf
    <button class="button" type="submit"><span>{{ config('story.buttons.'.$page->value) }}</span><span aria-hidden="true">↗</span></button>
</form>
