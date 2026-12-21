<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#4A0718">
    <title>@yield('title') — Harsa</title>
    @vite('resources/css/app.css')
</head>
<body data-theme="burgundy">
    <main class="error-page page-container">
        <p class="eyebrow">HARSA · SEBUAH CERITA UNTUKMU</p>
        <span class="error-number" aria-hidden="true">@yield('code')</span>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a class="button" href="{{ route('story.opening') }}"><span>Kembali ke pembukaan</span><span aria-hidden="true">↗</span></a>
    </main>
</body>
</html>
