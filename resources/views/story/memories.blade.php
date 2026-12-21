@extends('story.layout')
@section('content')
<section class="memories page-container">
    <div class="chapter-line"><span class="eyebrow">02 / DALAM SATU BINGKAI</span><span class="fine-line"></span><span class="small-serif">Putar sekali lagi.</span></div>
    <div class="section-heading"><span class="eyebrow">THE LITTLE MOMENTS</span><h1>Kalau waktu bisa <em>disimpan.</em></h1><p>Aku ingin menyimpannya di sini. Bersamamu.</p></div>
    <div class="memory-gallery" data-video-stack>
        <div class="gold-frame"><span class="frame-corner corner-tl" aria-hidden="true">❧</span><span class="frame-corner corner-tr" aria-hidden="true">❧</span><span class="frame-corner corner-bl" aria-hidden="true">❧</span><span class="frame-corner corner-br" aria-hidden="true">❧</span>
            @forelse ($media as $video)
                <figure class="video-card" data-video-id="{{ $video->slug }}"><video controls preload="{{ $loop->first ? 'metadata' : 'none' }}" playsinline aria-label="{{ $video->title }}"><source src="{{ route('story.media', $video->slug) }}" type="{{ $video->mime_type }}">Browser Anda tidak mendukung video ini.</video><figcaption><span>KENANGAN / 0{{ $loop->iteration }}</span><span>{{ $video->title }}</span></figcaption><p class="media-error" hidden>Video belum bisa diputar. Coba muat ulang halaman ini.</p></figure>
            @empty
                <div class="empty-video" data-placeholder><span>♡</span><h2>Ruang untuk kenangan.</h2><p>Video kenangan akan ditambahkan di sini.</p></div>
            @endforelse
        </div>
        <div class="video-navigation" hidden><button type="button" data-video-prev aria-label="Video sebelumnya">←</button><p aria-live="polite" data-video-counter></p><button type="button" data-video-next aria-label="Video berikutnya">→</button></div>
        <p class="video-hint">Satu per satu, seperti kita menikmati waktu.</p>
    </div>
    <div class="memory-ending" data-video-ending><span class="eyebrow">DAN UNTUK HARI-HARI SETELAH INI</span><h2>Selamat Menuju Dewasa, Ra.<br><em>Kamu akan tumbuh bersama cintaku</em></h2>@include('story.partials.advance')</div>
</section>
@endsection
