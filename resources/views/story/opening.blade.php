@extends('story.layout')
@section('content')
<section class="opening" aria-label="Pembukaan" data-opening>
    <div class="opening-top"><span class="wordmark">Harsa<span>.</span></span><span class="eyebrow">SEBUAH CERITA UNTUKMU</span><span class="edition">EDISI XVII / {{ $identity['year'] }}</span></div>
    <div class="opening-stage">
        <div class="botanical-plate opening-rose"><img src="{{ asset('assets/botanical/rose.jpg') }}" alt="" width="960" height="1243" fetchpriority="high"><span>Rosa gallica · Les Roses</span></div>
        <div class="opening-copy">
            <p class="eyebrow">DARI REZA, DENGAN CINTA</p>
            <button type="button" class="opening-message" data-opening-trigger aria-label="Baca pesan berikutnya">
                @foreach ($messages['opening'] as $message)
                    <span data-opening-message="{{ $loop->index }}">{{ $message }}</span>
                @endforeach
            </button>
            <div class="birthday-copy" data-birthday-message><p class="eyebrow">HARI INI, DUNIA MERAYAKANMU</p><h1>Selamat ulang<br>tahun ya, <em>ra.</em></h1><p>Ada sesuatu yang ingin aku ceritakan.<br>Pelan-pelan, bersama kamu.</p>@include('story.partials.advance')</div>
            <div class="opening-progress"><span class="opening-count">01 / 03</span><span class="progress-line"><i></i></span><span class="tap-hint">SENTUH PESANNYA UNTUK MELANJUTKAN</span></div>
        </div>
    </div>
    <div class="opening-bottom"><span>UNTUK SANG RANUM. UNTUK HARSA.</span><span>Satu perjalanan, banyak alasan untuk mencintaimu.</span><span aria-hidden="true">✦</span></div>
    <span class="sr-only">{{ $messages['birthday'] }}</span>
</section>
@endsection
