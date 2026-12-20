<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $page->label() }} — {{ $identity['title'] }}</title>
</head>
<body data-page="{{ $page->value }}" data-theme="{{ $page->value === 'gift' ? 'ivory' : 'burgundy' }}">
    @if ($page !== \App\Enums\StoryPage::Opening)
        @include('story.partials.navigation')
    @endif
    <main id="main-content">
        @yield('content')
        @if ($next)
            <form method="POST" action="{{ route('story.advance', $page->value) }}" data-story-advance>
                @csrf
                <button type="submit">{{ config('story.buttons.'.$page->value) }}</button>
            </form>
        @endif
    </main>
    @if ($page !== \App\Enums\StoryPage::Opening)
        @include('story.partials.footer')
    @endif
</body>
</html>
