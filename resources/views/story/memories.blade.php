@extends('story.layout')
@section('content')
<section class="memories page-container">
    <header class="memories-title"><h1>Kenangan <em>kita.</em></h1></header>
    <div class="memory-gallery" data-video-stack>
        <div class="gold-frame"><span class="frame-corner corner-tl" aria-hidden="true">❧</span><span class="frame-corner corner-tr" aria-hidden="true">❧</span><span class="frame-corner corner-bl" aria-hidden="true">❧</span><span class="frame-corner corner-br" aria-hidden="true">❧</span>
            @php($silentVideos = collect(config('story.media'))->where('silent', true)->pluck('slug'))
            @forelse ($media as $video)
                <figure class="video-card" data-video-id="{{ $video->slug }}" @if (!$loop->first) hidden @endif>
                    <video controls preload="{{ $loop->first ? 'metadata' : 'none' }}" playsinline
                           @if ($silentVideos->contains($video->slug)) data-silent @endif aria-label="{{ $video->title }}">
                        <source {{ $loop->first ? 'src' : 'data-src' }}="{{ route('story.media', $video->slug) }}" type="{{ $video->mime_type }}">
                        Browser Anda tidak mendukung video ini.
                    </video>
                    <figcaption>
                        <span>KENANGAN / {{ sprintf('%02d', $loop->iteration) }}</span>
                        <span>{{ $video->title }}</span>
                    </figcaption>
                    <p class="media-error" hidden>Video belum bisa diputar. Coba muat ulang halaman ini.</p>
                </figure>
            @empty
                <div class="empty-video" data-placeholder><span>♡</span><h2>Ruang untuk kenangan.</h2><p>Video kenangan akan ditambahkan di sini.</p></div>
            @endforelse
        </div>
        <div class="video-navigation" hidden>
            <button type="button" data-video-prev aria-label="Video sebelumnya">←</button>
            <p aria-live="polite" data-video-counter></p>
            <button type="button" data-video-next aria-label="Video berikutnya">→</button>
        </div>
    </div>
    @if ($album)
        <section class="photo-world" tabindex="-1" aria-label="Album foto kenangan" data-album="{{ json_encode($album) }}" data-sheet="{{ route('story.album') }}">
            <h2>Dunia kecil kita</h2>
            <div class="photo-sphere" tabindex="0" role="group" aria-label="Album foto. Geser atau gunakan tombol panah untuk memutar."></div>
            <p>Geser untuk menjelajahi foto.</p>
            @foreach (['kanan', 'kiri', 'kanan'] as $direction)
                <div class="ribbon-window"><div class="photo-strip" data-direction="{{ $direction }}" tabindex="0" aria-label="Deretan foto {{ $loop->iteration }}"></div></div>
            @endforeach
        </section>
    @endif
    <div class="memory-ending" data-video-ending><span class="eyebrow">DAN UNTUK HARI-HARI SETELAH INI</span><h2>Selamat Menuju Dewasa, Ra.<br><em>Kamu akan tumbuh bersama cintaku</em></h2></div>
    <div class="album-next">@include('story.partials.advance')</div>
</section>
@endsection
