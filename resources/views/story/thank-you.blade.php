@extends('story.layout')
@section('content')
<section class="closing page-container">
    <p class="eyebrow">04 / DAN PADA AKHIRNYA</p>
    <h1>{{ $messages['closing'] }}<em>telah menjadi kamu.</em></h1>
    <div class="sunflower" data-sunflower-reveal role="img" aria-label="Satu bunga matahari mekar">
        <svg viewBox="0 0 300 360"><defs><radialGradient id="petal-gold"><stop stop-color="#e9b951"/><stop offset="1" stop-color="#bd7528"/></radialGradient><radialGradient id="flower-center"><stop stop-color="#653c24"/><stop offset="1" stop-color="#251510"/></radialGradient></defs><path class="flower-stem" d="M150 155q-12 100 8 187M153 282q-53-3-58-50 48-1 58 50M150 246q44-4 51-48-45 5-51 48" fill="#69704a" stroke="#868857" stroke-width="3"/><g class="flower-head">@for($i=0;$i<18;$i++)<ellipse class="sunflower-petal" cx="150" cy="92" rx="15" ry="49" fill="url(#petal-gold)" transform="rotate({{ $i*20 }} 150 150)" style="--petal:{{ $i }}"/>@endfor<circle cx="150" cy="150" r="40" fill="url(#flower-center)"/>@for($i=0;$i<36;$i++)<circle cx="{{ 150 + cos($i * 2.4) * sqrt($i) * 5.5 }}" cy="{{ 150 + sin($i * 2.4) * sqrt($i) * 5.5 }}" r="1.8" fill="#bc9153" opacity=".6"/>@endfor</g></svg>
    </div>
    <p class="closing-message">Di antara banyak hal yang ingin kusampaikan,<br>yang paling sederhana tetap sama:<br><strong>aku bahagia ada kamu.</strong></p>
    <span class="signature">Dengan seluruh cintaku, Reza Arrofi.</span>
    <a class="text-link" href="{{ route('story.show', 'appreciation') }}">Kunjungi lagi cerita kita <span aria-hidden="true">↗</span></a>
</section>
@endsection
