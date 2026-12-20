@extends('story.layout')
@section('content')
<h1>{{ $page->label() }}</h1>
<p>{{ $messages['appreciation'] }}</p>
<ol aria-label="Timeline perjalanan">
    @forelse ($timeline as $event)
        <li>
            <time datetime="{{ $event->occurred_on->toDateString() }}">{{ $event->occurred_on->format('d/m/Y') }}</time>
            <h2>{{ $event->title }}</h2>
            <p>{{ $event->description }}</p>
            @if ($event->media)
                <img src="{{ route('story.media', $event->media->slug) }}" alt="{{ $event->media->alt_text }}" loading="lazy" width="360">
            @endif
        </li>
    @empty
        <li data-placeholder>Kenangan dan tanggal perjalanan akan ditambahkan di sini.</li>
    @endforelse
</ol>
<p>{{ $messages['seventeen'] }}</p>
@endsection
