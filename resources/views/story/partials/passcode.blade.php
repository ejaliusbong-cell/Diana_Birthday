<form id="opening-code" class="passcode" method="POST" action="{{ route('story.advance', $page->value) }}"
      data-story-advance="{{ $next->value }}" aria-labelledby="passcode-title" tabindex="-1" hidden>
    @csrf
    <input type="hidden" name="passcode" autocomplete="off">
    <div class="passcode-seal" aria-hidden="true">
        <svg viewBox="0 0 32 36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
            <path d="M8 15V10a8 8 0 0 1 16 0v5" />
            <rect x="3" y="14" width="26" height="20" rx="6"/>
            <path fill="currentColor" stroke="none" d="M16 29c-2-1.7-6-4-6-7a3.25 3.25 0 0 1 6-1.5A3.25 3.25 0 0 1 22 22c0 3-4 5.3-6 7"/>
        </svg>
    </div>
    <h2 id="passcode-title">Rahasia <em>kita</em></h2>
    <p class="passcode-note" role="status">Masukkan enam angka, Ra.</p>
    <div class="passcode-dots" aria-hidden="true">
        @for ($i = 0; $i < 6; $i++)
            <span></span>
        @endfor
    </div>
    <span class="sr-only" aria-live="polite" data-digit-count></span>
    <fieldset aria-label="Papan angka">
        @foreach (range(1, 9) as $digit)
            <button type="button" data-digit="{{ $digit }}">{{ $digit }}</button>
        @endforeach
        <button type="button" data-back aria-label="Kembali ke ucapan">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
        </button>
        <button type="button" data-digit="0">0</button>
        <button type="button" data-delete aria-label="Hapus angka terakhir">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5h11a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H9l-7-7zM11 9l6 6m0-6-6 6"/></svg>
        </button>
    </fieldset>
</form>
