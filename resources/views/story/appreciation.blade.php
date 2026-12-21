@extends('story.layout')
@section('content')
<section class="appreciation-hero page-container">
    <div class="chapter-line"><span class="eyebrow">01 / SEBUAH RASA SYUKUR</span><span class="fine-line"></span><span class="small-serif">Untukmu, selalu.</span></div>
    <div class="appreciation-grid"><div><h1>Beberapa hal<br>menjadi indah,<br><em>karena kamu.</em></h1><p class="body-copy">{{ $messages['appreciation'] }}</p><p class="signature">Dengan cinta, Reza.</p></div><div class="appreciation-art"><span class="orbit orbit-one"></span><span class="orbit orbit-two"></span><div class="botanical-plate"><img src="{{ asset('assets/botanical/rose.jpg') }}" alt="Ilustrasi botani vintage mawar merah" width="960" height="1243"><span>Rosa gallica purpuro-violacea magna · 1824</span></div><span class="art-caption">SOME THINGS BLOOM<br>BECAUSE OF YOU.</span></div></div>
</section>
<section class="timeline-section page-container">
    <div class="section-heading"><span class="eyebrow">POTONGAN CERITA KITA</span><h2>Yang ingin <em>aku simpan.</em></h2><p>Bukan tentang seberapa banyak waktu.<br>Tapi tentang siapa yang ada di dalamnya.</p></div>
    <ol class="timeline" aria-label="Timeline perjalanan">
        @forelse ($timeline as $event)
            <li><div class="timeline-date"><time datetime="{{ $event->occurred_on->toDateString() }}">{{ $event->occurred_on->format('d / m / Y') }}</time></div><div class="timeline-entry"><h3>{{ $event->title }}</h3><p>{{ $event->description }}</p>@if($event->media)<img src="{{ route('story.media', $event->media->slug) }}" alt="{{ $event->media->alt_text }}" loading="lazy" width="600" height="700">@endif</div></li>
        @empty
            <li data-placeholder><div class="timeline-date">CERITA PERTAMA</div><div class="timeline-entry"><span class="draft-label">KENANGAN AKAN DILENGKAPI</span><h3>Sebuah awal.</h3><p>Ruang untuk menyimpan awal perjalanan kita. Cerita dan tanggalnya akan ditambahkan di sini.</p></div></li>
            <li data-placeholder><div class="timeline-date">HALAMAN BERIKUTNYA</div><div class="timeline-entry"><span class="draft-label">KENANGAN AKAN DILENGKAPI</span><h3>Hal-hal kecil yang tinggal.</h3><p>Ruang untuk momen sederhana yang ingin kita kenang, lengkap dengan foto dan kisahnya.</p></div></li>
        @endforelse
    </ol>
    <div class="birthday-note"><span class="large-number" aria-hidden="true">17</span><p class="eyebrow">UNTUK BAB BARUMU</p><h2>{{ $messages['seventeen'] }}</h2><p>Semoga ada begitu banyak hal baik<br>yang menemukan jalan pulang kepadamu.</p>@include('story.partials.advance')</div>
</section>
@endsection
