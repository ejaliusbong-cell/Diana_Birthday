@extends('story.layout')
@section('content')
<section class="gift-page page-container">
    <div class="chapter-line"><span class="eyebrow">03 / SEBUAH JANJI KECIL</span><span class="fine-line"></span><span class="small-serif">Dari hati, untuk hati.</span></div>
    <div class="section-heading"><span class="eyebrow">SOMETHING TO HOLD CLOSE</span><h1>Hadiah Untukmu, <em>Ra.</em></h1><p>Ada rasa yang ingin kuberi bentuk.<br>Agar bisa selalu dekat denganmu.</p></div>
    <div class="gift-collage" data-photo-collage>
        @foreach ($media->where('kind', 'photo')->take(3) as $photo)
            <figure class="gift-photo">
                <img src="{{ route('story.media', $photo->slug) }}" alt="{{ $photo->alt_text }}" loading="lazy" width="600" height="800">
                <figcaption><span>0{{ $loop->iteration }}</span>{{ $photo->title }}</figcaption>
            </figure>
        @endforeach
        <div class="gift-botanical">
            <img src="{{ asset('assets/flowers/white-lily.webp') }}" alt="Foto lili putih" width="3898" height="5755">
            <span>little moments,<br><em>all of my heart.</em></span>
        </div>
    </div>
    <section class="ring-section" aria-label="Hadiah cincin">
        <div class="ring-portrait">@if ($ring = $media->firstWhere('kind', 'ring'))<img src="{{ route('story.media', $ring->slug) }}" alt="{{ $ring->alt_text }}" loading="lazy" width="700" height="800">@else<figure><img src="{{ asset('assets/flowers/ring.jpg') }}" alt="Contoh cincin emas putih" loading="lazy"><figcaption>Foto referensi cincin</figcaption></figure>@endif</div>
        <div class="gift-letter"><p class="eyebrow">UNTUKMU, DAN HARI ESOK KITA</p><h2>Bukan sekadar<br><em>sebuah hadiah.</em></h2><p>{{ $messages['gift'] }}</p><span class="signature">Selalu, Reza.</span></div>
    </section>
    <div class="gift-next"><p>Masih ada satu hal lagi…</p>@include('story.partials.advance')</div>
</section>
@endsection
