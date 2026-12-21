@extends('story.layout')
@section('content')
<section class="letter-opening" data-opening aria-label="Pembukaan">
    <div class="letter-inner">
        <button class="opening-message" type="button" data-opening-trigger>
            @foreach ($messages['opening'] as $message)
                <span data-opening-message>{{ $message }}</span>
            @endforeach
        </button>
        <p class="opening-progress">Sentuh pesannya untuk melanjutkan</p>
        <div class="birthday-copy" data-birthday-message>
            <h1>{{ $messages['birthday'] }}</h1>
            @include('story.partials.advance')
        </div>
    </div>
</section>
@endsection
