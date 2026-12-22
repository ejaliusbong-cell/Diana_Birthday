@extends('story.layout')
@section('content')
<section class="letter-opening" data-opening aria-label="Pembukaan">
    <div class="letter-inner">
        <header class="letter-byline">
            <span>Harsa.</span><span>SEBUAH CERITA UNTUKMU</span><span>EDISI XVII / {{ $identity['year'] }}</span>
        </header>
        <p class="eyebrow">DARI REZA, DENGAN CINTA</p>
        <button class="opening-message" type="button" data-opening-trigger>
            @foreach (array_slice($messages['opening'], 0, -1) as $message)
                <span data-opening-message>{{ $message }}</span>
            @endforeach
        </button>
        <p class="opening-message" data-opening-last>{{ last($messages['opening']) }}</p>
        <p class="opening-progress">SENTUH PESANNYA UNTUK MELANJUTKAN</p>
        <div class="birthday-copy" data-birthday-message>
            <p class="eyebrow">HARI INI, DUNIA MERAYAKANMU</p>
            <h1>{{ $messages['birthday'] }}</h1>
            <p>Ada sesuatu yang ingin aku ceritakan.<br>Pelan-pelan, bersama kamu.</p>
            @include('story.partials.advance')
        </div>
        <footer class="letter-signature">
            <span>UNTUK SANG RANUM. UNTUK HARSA.</span>
            <span>Satu perjalanan, banyak alasan untuk mencintaimu.</span>
        </footer>
    </div>
</section>
@endsection
