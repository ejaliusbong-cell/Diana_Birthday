// The player lives outside the chapters replaced by the flower transition.
export function setupStoryMusic(remember) {
    const audio = document.querySelector('#story-music');
    if (!audio) return;

    const button = document.querySelector('.music-toggle');
    let enabled = remember.get('music-off') !== 'true';
    let restarting = false;
    let animation;
    let position = Number(remember.get('music-position')) || 0;
    audio.volume = 0;
    button.hidden = false;

    function render() {
        const playing = !audio.paused && !audio.error;
        button.classList.toggle('is-playing', playing);
        button.title = audio.error ? 'Coba putar musik lagi' : playing ? 'Jeda musik' : 'Putar musik';
        button.setAttribute('aria-label', button.title);
    }

    function mix() {
        cancelAnimationFrame(animation);
        if (audio.paused) return;
        const video = document.querySelector('.video-card:not([hidden]) video');
        const audible = video && !video.hasAttribute('data-silent') && video.readyState >= HTMLMediaElement.HAVE_FUTURE_DATA
            && !video.paused && !video.ended && !video.muted && video.volume > 0;
        const target = restarting ? 0 : audible ? 0.06 : 0.35;
        const from = audio.volume;
        const duration = target < from ? 350 : 1200;
        const start = performance.now();
        function fade(now) {
            const t = Math.min(1, Math.max(0, (now - start) / duration));
            audio.volume = from + (target - from) * (1 - Math.cos(Math.PI * t)) / 2;
            if (t < 1) animation = requestAnimationFrame(fade);
        }
        animation = requestAnimationFrame(fade);
    }

    function play() {
        if (!enabled || restarting || !audio.paused) return;
        if (audio.error) audio.load();
        audio.volume = 0;
        audio.play().catch(render);
    }

    audio.addEventListener('loadedmetadata', () => {
        if (position > 0 && position < audio.duration) audio.currentTime = position;
        position = 0;
    });
    audio.addEventListener('playing', () => {
        render();
        mix();
    });
    audio.addEventListener('pause', render);
    audio.addEventListener('error', render);
    button.addEventListener('click', () => {
        enabled = audio.paused;
        remember.set('music-off', !enabled);
        if (enabled) play();
        else audio.pause();
    });

    // Use a real user gesture, including when a browser blocks automatic resume.
    document.addEventListener('click', (event) => {
        if (!button.contains(event.target) && !event.target.closest('video')) play();
    }, true);
    for (const type of ['playing', 'waiting', 'pause', 'ended', 'error', 'volumechange']) {
        document.addEventListener(type, (event) => {
            if (event.target instanceof HTMLVideoElement && event.target.closest('.video-card')) mix();
        }, true);
    }
    window.addEventListener('pagehide', () => {
        remember.set('music-position', restarting ? 0 : audio.currentTime || position);
    });
    if (position > 0) play();

    return {
        mix,
        fadeOut() {
            restarting = true;
            mix();
        },
        finishRestart(success) {
            restarting = false;
            if (success) {
                audio.pause();
                audio.currentTime = 0;
                position = 0;
                remember.remove('music-position');
            } else {
                mix();
            }
        },
    };
}
