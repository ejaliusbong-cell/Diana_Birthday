
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { animate } from 'framer-motion/dom';

const reduce = matchMedia('(prefers-reduced-motion: reduce)');

function setupLily(section, signal) {
    const scene = section.querySelector('.lily-scene');
    const video = scene.querySelector('video');
    const messages = [...section.querySelector('.lily-letter').children];
    let active = -1;
    let progress = 0;
    let frame = 0;
    function seek() {
        if (!reduce.matches && !video.seeking && Number.isFinite(video.duration)) {
            const time = progress * Math.max(0, video.duration - 0.05);
            if (Math.abs(time - video.currentTime) > 0.045 || (time === 0 && video.currentTime > 0)) {
                video.currentTime = time;
            }
        }
    }
    function update() {
        frame = 0;
        const travel = Math.max(1, section.offsetHeight - scene.offsetHeight);
        const distance = Math.max(0, -section.getBoundingClientRect().top);
        // Reserve the first 80svh for expanding the still, then scrub the film.
        const expansion = travel * 80 / 300;
        const zoom = Math.min(1, distance / expansion);
        const eased = zoom * zoom * (3 - 2 * zoom);
        scene.style.setProperty('--lily-inset', 1 - eased);
        scene.style.setProperty('--lily-caption', Math.max(0, (zoom - 0.8) / 0.2));
        progress = Math.min(1, Math.max(0, (distance - expansion) / (travel - expansion)));
        const index = Math.min(messages.length - 1, Math.floor(progress * messages.length));
        if (active !== index || reduce.matches) {
            active = index;
            messages.forEach((message, i) => { message.hidden = !reduce.matches && i !== index; });
            if (!reduce.matches) animate(messages[index], { opacity: [0, 1], y: [4, 0] }, { duration: 0.5, ease: 'easeOut' });
        }
        seek();
    }
    function schedule() { if (!frame) frame = requestAnimationFrame(update); }
    addEventListener('scroll', schedule, { passive: true, signal });
    addEventListener('resize', schedule, { signal });
    video.addEventListener('loadedmetadata', schedule, { signal });
    video.addEventListener('seeked', seek, { signal });
    reduce.addEventListener('change', () => { active = -1; schedule(); }, { signal });
    signal.addEventListener('abort', () => cancelAnimationFrame(frame));
    section.classList.add('scrubbable');
    update();
}

export function initializeMotion(signal) {
    let lenis;
    function syncPreference() {
        lenis?.destroy();
        lenis = reduce.matches ? null : new Lenis({ autoRaf: true, anchors: true, duration: 1.05 });
    }
    syncPreference();
    reduce.addEventListener('change', syncPreference, { signal });
    signal.addEventListener('abort', () => lenis?.destroy());
    const lily = document.querySelector('.lily-scroll');
    if (lily) {
        setupLily(lily, signal);
        const nav = document.querySelector('.story-nav');
        const syncNav = () => nav.classList.toggle('has-scrolled', window.scrollY > 2);
        syncNav();
        window.addEventListener('scroll', syncNav, { passive: true, signal });
    }
    const album = document.querySelector('.photo-world');
    if (album) {
        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            observer.disconnect();
            import('./photo-world').then(({ mountAlbum }) => {
                if (!signal.aborted) mountAlbum(album, signal);
            });
        }, { rootMargin: '500px' });
        observer.observe(album);
        signal.addEventListener('abort', () => observer.disconnect());
    }
}

export async function burst(veil, destination, signal) {
    const { play } = await import('./flower-bomb/player');
    if (signal.aborted) return null;
    return play(veil.querySelector('.petals'), destination, signal);
}
