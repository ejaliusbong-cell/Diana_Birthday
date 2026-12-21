<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="{{ $page->value === 'gift' ? '#F8F5EF' : '#4A0718' }}">
    <meta name="description" content="Sebuah perjalanan kecil, dirangkai dengan cinta untuk Harsa.">
    <title>{{ $page->label() }} — {{ $identity['title'] }}</title>
    <script>document.documentElement.classList.add('js');try{const effect=sessionStorage.getItem('harsa.transition');if(effect){document.documentElement.classList.add('is-arriving');document.documentElement.dataset.transition=effect;}}catch{}</script>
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
        @include('story.partials.footer')
    @endif
    <div class="transition-veil" aria-hidden="true"><div class="petals">@for ($i = 0; $i < 24; $i++)<i style="--i:{{ $i }}"></i>@endfor</div><span>Dengan cinta, untukmu.</span></div>
    <div class="journey-error" role="alert" hidden></div>
</body>
</html>
