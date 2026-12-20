@extends('story.layout')
@section('content')
<section aria-label="Pembukaan" data-opening>
    @foreach ($messages['opening'] as $message)
        <p data-opening-message="{{ $loop->index }}">{{ $message }}</p>
    @endforeach
    <p data-birthday-message>{{ $messages['birthday'] }}</p>
</section>
@endsection
