@extends('story.layout')
@section('content')
<section class="gift-page page-container">
    <div class="chapter-line"><span class="eyebrow">03 / SEBUAH JANJI KECIL</span><span class="fine-line"></span><span class="small-serif">Dari hati, untuk hati.</span></div>
    <div class="section-heading"><span class="eyebrow">SOMETHING TO HOLD CLOSE</span><h1>Hadiah Untukmu, <em>Ra.</em></h1><p>Ada rasa yang ingin kuberi bentuk.<br>Agar bisa selalu dekat denganmu.</p></div>
    <div class="gift-collage" data-photo-collage>
        <div class="gift-botanical"><img src="{{ asset('assets/botanical/lily.jpg') }}" alt="Ilustrasi vintage bunga lili putih" width="3898" height="5755"><span>Lilium candidum</span></div>
        @foreach ($media->where('kind', 'photo')->take(3) as $photo)
            <figure class="polaroid photo-{{ $loop->iteration }}"><img src="{{ route('story.media', $photo->slug) }}" alt="{{ $photo->alt_text }}" loading="lazy" width="600" height="800"><figcaption><span>0{{ $loop->iteration }}</span>{{ $photo->title }}</figcaption></figure>
        @endforeach
        <span class="collage-note">little moments,<br><em>all of my heart.</em></span>
    </div>
    <section class="ring-section" aria-label="Hadiah cincin">
        <div class="ring-portrait">@if ($ring = $media->firstWhere('kind', 'ring'))<img src="{{ route('story.media', $ring->slug) }}" alt="{{ $ring->alt_text }}" loading="lazy" width="700" height="800">@else<div class="ring-placeholder" data-placeholder><svg viewBox="0 0 200 220" aria-hidden="true"><circle cx="100" cy="130" r="57" fill="none" stroke="currentColor" stroke-width="3"/><circle cx="100" cy="130" r="49" fill="none" stroke="currentColor"/><path d="m80 66 20-26 20 26-20 25Z M80 66h40 M100 40v51" fill="none" stroke="currentColor" stroke-width="2"/></svg><span>SEBUAH SIMBOL, SEBUAH HARAPAN</span><p>Foto cincin akan ditambahkan di sini.</p></div>@endif</div>
        <div class="gift-letter"><p class="eyebrow">UNTUKMU, DAN HARI ESOK KITA</p><h2>Bukan sekadar<br><em>sebuah hadiah.</em></h2><p>{{ $messages['gift'] }}</p><span class="signature">Selalu, Reza.</span></div>
    </section>
    <div class="gift-next"><p>Masih ada satu hal lagi…</p>@include('story.partials.advance')</div>
</section>
@endsection
