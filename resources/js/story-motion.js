
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { animate } from 'framer-motion/dom';

const reduce = matchMedia('(prefers-reduced-motion: reduce)');

function setupLily(section) {
    const scene = section.querySelector('.lily-scene');
    const video = scene.querySelector('video');
    const messages = [...section.querySelector('.lily-letter').children];
    let active = -1;
    let progress = 0;
    let frame = 0;
    function seek() {
        if (!reduce.matches && !video.seeking && Number.isFinite(video.duration)) {
            const time = progress * Math.max(0, video.duration - 0.05);
            if (Math.abs(time - video.currentTime) > 0.045) video.currentTime = time;
        }
    }
    function update() {
        frame = 0;
        const travel = section.offsetHeight - scene.offsetHeight;
        progress = Math.min(1, Math.max(0, -section.getBoundingClientRect().top / Math.max(travel, 1)));
        const index = Math.min(messages.length - 1, Math.floor(progress * messages.length));
        if (active !== index || reduce.matches) {
            active = index;
            messages.forEach((message, i) => { message.hidden = !reduce.matches && i !== index; });
            if (!reduce.matches) animate(messages[index], { opacity: [0, 1], y: [4, 0] }, { duration: 0.5, ease: 'easeOut' });
        }
        seek();
    }
    function schedule() { if (!frame) frame = requestAnimationFrame(update); }
    addEventListener('scroll', schedule, { passive: true });
    addEventListener('resize', schedule);
    video.addEventListener('loadedmetadata', schedule);
    video.addEventListener('seeked', seek);
    reduce.addEventListener('change', () => { active = -1; schedule(); });
    section.classList.add('scrubbable');
    update();
}

export function initializeMotion() {
    let lenis;
    function syncPreference() {
        lenis?.destroy();
        lenis = reduce.matches ? null : new Lenis({ autoRaf: true, anchors: true, duration: 1.05 });
    }
    syncPreference();
    reduce.addEventListener('change', syncPreference);
    const lily = document.querySelector('.lily-scroll');
    if (lily) setupLily(lily);
    const album = document.querySelector('.photo-world');
    if (album) {
        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            observer.disconnect();
            import('./photo-world').then(({ mountAlbum }) => mountAlbum(album));
        }, { rootMargin: '500px' });
        observer.observe(album);
    }
}

export async function burst(veil, url) {
    const { play } = await import('./flower-bomb/player');
    const destination = new URL(url, window.location.href).pathname.split('/').filter(Boolean).pop() || 'opening';
    await play(veil.querySelector('.petals'), destination);
}
