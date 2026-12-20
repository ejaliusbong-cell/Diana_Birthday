@extends('story.layout')
@section('content')
<h1>{{ $page->label() }}</h1>
<div data-video-stack>
    @forelse ($media as $video)
        <figure data-video-id="{{ $video->slug }}">
            <video controls preload="none" playsinline width="360" aria-label="{{ $video->title }}">
                <source src="{{ route('story.media', $video->slug) }}" type="{{ $video->mime_type }}">
                Browser Anda tidak mendukung video ini.
            </video>
            <figcaption>{{ $video->title }}</figcaption>
        </figure>
    @empty
        <p data-placeholder>Video kenangan akan ditambahkan di sini.</p>
    @endforelse
</div>
<p data-video-ending>{{ $messages['video_ending'] }}</p>
@endsection
