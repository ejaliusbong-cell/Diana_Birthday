<nav class="story-nav" aria-label="Perjalanan cerita">
    <a class="monogram" href="{{ route('story.opening') }}" aria-label="Harsa — kembali ke pembukaan">H<span>.</span></a>
    <ol>
        @foreach ($pages as $destination)
            @php($shortLabel = ['opening' => 'Awal', 'appreciation' => 'Cerita', 'memories' => 'Kenangan', 'gift' => 'Hadiah', 'thank-you' => 'Penutup'][$destination->value])
            <li>
                @if (in_array($destination->value, $visited, true))
                    <a href="{{ $destination->url() }}" aria-label="{{ $destination->label() }}" @if ($destination === $page) aria-current="page" @endif><span class="nav-number">0{{ $loop->iteration }}</span><span class="nav-label">{{ $destination->label() }}</span><span class="nav-short" aria-hidden="true">{{ $shortLabel }}</span></a>
                @else
                    <span class="nav-locked" aria-disabled="true" aria-label="{{ $destination->label() }} — terkunci" title="Buka halaman sebelumnya dahulu"><span class="nav-number">0{{ $loop->iteration }}</span><span class="nav-label">{{ $destination->label() }}</span><span class="nav-short" aria-hidden="true">{{ $shortLabel }}</span><span class="lock-icon" aria-hidden="true">⌑</span></span>
                @endif
            </li>
        @endforeach
    </ol>
    <span class="nav-note">UNTUK HARSA</span>
</nav>
