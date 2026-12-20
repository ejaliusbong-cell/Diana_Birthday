@extends('story.layout')
@section('content')
<h1>{{ $page->label() }}</h1>
<div data-photo-collage>
    @forelse ($media->where('kind', 'photo') as $photo)
        <figure>
            <img src="{{ route('story.media', $photo->slug) }}" alt="{{ $photo->alt_text }}" loading="lazy" width="360">
            <figcaption>{{ $photo->title }}</figcaption>
        </figure>
    @empty
        <p data-placeholder>Foto bersama akan ditambahkan di sini.</p>
    @endforelse
</div>
<section aria-label="Hadiah cincin">
    @if ($ring = $media->firstWhere('kind', 'ring'))
        <img src="{{ route('story.media', $ring->slug) }}" alt="{{ $ring->alt_text }}" loading="lazy" width="480">
    @else
        <p data-placeholder>Foto cincin akan ditambahkan di sini.</p>
    @endif
    <p>{{ $messages['gift'] }}</p>
</section>
@endsection
