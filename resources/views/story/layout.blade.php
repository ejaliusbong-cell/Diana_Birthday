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
        document.documentElement.classList.add('js', 'is-arriving');
        // Uncover the page even if the application bundle fails to load.
        setTimeout(() => document.documentElement.classList.remove('is-arriving'), 3500);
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
    <div class="transition-veil" aria-hidden="true"><div class="petals"></div></div>
    <div class="journey-error" role="alert" hidden></div>
</body>
</html>
