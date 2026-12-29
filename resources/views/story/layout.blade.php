<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="{{ match ($page->value) { 'opening', 'thank-you' => '#E5D8F0', 'gift' => '#F8F5EF', default => '#FBFAF8' } }}">
    <meta name="description" content="Sebuah perjalanan kecil, dirangkai dengan cinta untuk Harsa.">
    <title>{{ $page->label() }} — {{ $identity['title'] }}</title>
    <script>
        document.documentElement.classList.add('js');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-page="{{ $page->value }}" data-theme="{{ $page->value === 'gift' ? 'ivory' : 'burgundy' }}">
    <a class="skip-link" href="#main-content">Langsung ke cerita</a>
    @if ($page !== \App\Enums\StoryPage::Opening)
        @include('story.partials.navigation')
    @endif
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>
    @if ($page !== \App\Enums\StoryPage::Opening)
        @if ($page !== \App\Enums\StoryPage::ThankYou)
            @include('story.partials.footer')
        @endif
    @endif
    @if (is_file(config('story.music_path')))
        <audio id="story-music" src="{{ route('story.music') }}" preload="none" loop></audio>
        <button type="button" class="music-toggle" aria-controls="story-music" aria-label="Putar musik" title="Putar musik" hidden>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <path d="M4 10v4M8 6v12M12 3v18M16 7v10M20 10v4"/>
                <path class="music-slash" d="M3 3l18 18"/>
            </svg>
        </button>
    @endif
    <div class="transition-veil" data-lenis-prevent aria-hidden="true"><div class="petals"></div></div>
    <div class="journey-error" role="alert" hidden></div>
</body>
</html>
