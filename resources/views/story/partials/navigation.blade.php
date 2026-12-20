<nav aria-label="Perjalanan cerita">
    <ul>
        @foreach ($pages as $destination)
            <li>
                @if (in_array($destination->value, $visited, true))
                    <a href="{{ $destination->url() }}" @if ($destination === $page) aria-current="page" @endif>{{ $destination->label() }}</a>
                @else
                    <span aria-disabled="true">{{ $destination->label() }} — terkunci</span>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
