@extends('story.layout')
@section('content')
<section class="final-note">
    <img class="final-photo" src="{{ route('story.closing-photo') }}" fetchpriority="high" alt="">
    <div class="final-copy">
        <h1>
            @foreach ($messages['closing'] as $line)
                <span aria-hidden="{{ $loop->first ? 'false' : 'true' }}">{{ $line }}</span>
            @endforeach
        </h1>
        <p>{{ $messages['closing_dedication'] }}</p>
        <form method="POST" action="{{ route('story.restart') }}" data-story-restart>
            @csrf
            <button class="button" type="submit">mau melihatnya kembali, ra?</button>
        </form>
    </div>
</section>
@endsection
