@extends('story.layout')
@section('content')
<section class="journey-portrait">
    <img src="{{ route('story.portrait') }}" alt="Diana Aliffa Puteri" fetchpriority="high">
    <div class="portrait-copy">
        <h1><span>From, Jeje</span><span>Diana Aliffa Puteri</span></h1>
        <p>untuk sang kekasihku, Ranum.</p>
    </div>
</section>
<section class="journey-profile" aria-labelledby="profile-title">
    <img src="{{ route('story.portrait') }}" loading="lazy" alt="">
    <div>
        <h2 id="profile-title">Biodata</h2>
        <dl>
            @foreach (config('story.biodata') as $label => $value)
                <div><dt>{{ $label }}</dt><dd>{{ $value ?? '—' }}</dd></div>
            @endforeach
        </dl>
    </div>
</section>
<section class="lily-scroll">
    <div class="lily-scene">
        <video muted playsinline preload="metadata" poster="{{ asset('assets/flowers/lily-poster.jpg') }}" src="{{ route('story.lily-film') }}" aria-hidden="true"></video>
        <div class="lily-letter">
            <h2>Terima kasih, Ra.</h2>
            @foreach (['Untuk senyum yang kamu bagikan.', 'Untuk kehangatan yang kamu bawa.', 'Untuk hal kecil yang terasa lebih berarti bersamamu.'] as $line)
                <p>{{ $line }}</p>
            @endforeach
        </div>
    </div>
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
