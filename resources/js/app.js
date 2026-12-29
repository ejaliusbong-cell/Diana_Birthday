import '../css/chapters.css';
import { burst, initializeMotion } from './story-motion';
initializeMotion();
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const pause = (duration) => new Promise((resolve) => setTimeout(resolve, reducedMotion.matches ? 0 : duration));
const remember = {
    get(key) { try { return sessionStorage.getItem(`harsa.${key}`); } catch { return null; } },
    set(key, value) { try { sessionStorage.setItem(`harsa.${key}`, String(value)); } catch { /* The journey also works without browser storage. */ } },
    remove(key) { try { sessionStorage.removeItem(`harsa.${key}`); } catch { /* Browser storage is optional. */ } },
};
const veil = document.querySelector('.transition-veil');
const notice = document.querySelector('.journey-error');
let navigating = false;
function suspendVideo(video) {
    video.pause();
    const source = video.querySelector('source');
    if (!source?.hasAttribute('src')) return;
    video.dataset.position = video.currentTime || 0;
    source.dataset.src = source.getAttribute('src');
    source.removeAttribute('src');
    video.load();
}
function restoreVideo(video) {
    const source = video.querySelector('source');
    if (!source?.dataset.src || source.hasAttribute('src')) return;
    source.src = source.dataset.src;
    video.addEventListener('loadedmetadata', () => {
        const position = Number(video.dataset.position) || 0;
        if (position < video.duration) video.currentTime = position;
    }, { once: true });
    video.load();
}
function showError(message) {
    notice.textContent = message;
    notice.hidden = false;
}
async function navigate(url) {
    const effect = reducedMotion.matches ? 'fade' : 'bloom';
    document.querySelectorAll('video').forEach(suspendVideo);
    veil.dataset.effect = effect;
    veil.classList.add('is-covering');
    if (effect === 'bloom') {
        try { await burst(veil, url); } catch { /* Navigation still works if the animation is unavailable. */ }
    }
    else await pause(720);
    remember.set('transition', effect);
    window.location.assign(url);
}
async function revealPage() {
    const html = document.documentElement;
    const effect = remember.get('transition') || 'bloom';
    veil.dataset.effect = effect;
    const fonts = document.fonts;
    if (fonts) {
        const ready = Promise.allSettled([
            fonts.load('500 1em Cormorant'),
            fonts.load('400 1em "Instrument Sans"'),
        ]).then(() => fonts.ready);
        await Promise.race([ready, new Promise(resolve => setTimeout(resolve, 1800))]);
    }
    await new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)));
    html.classList.remove('is-arriving');
    remember.remove('transition');
}
revealPage().then(() => {
    const lines = document.querySelectorAll('.final-copy h1 span');
    if (lines.length < 2) return;
    let current = 0;
    setInterval(() => {
        lines[current].setAttribute('aria-hidden', 'true');
        current = (current + 1) % lines.length;
        lines[current].setAttribute('aria-hidden', 'false');
    }, 5000);
});
const storyForms = document.querySelectorAll('[data-story-advance], [data-story-restart]');
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        navigating = false;
        veil.removeAttribute('style');
        veil.querySelector('.petals').removeAttribute('style');
        veil.querySelector('.petals').replaceChildren();
        document.documentElement.classList.remove('is-arriving');
        veil.classList.remove('is-covering');
        storyForms.forEach(form => { form.querySelector('button').disabled = false; });
        document.querySelectorAll('.video-card:not([hidden]) video').forEach(restoreVideo);
    }
});
storyForms.forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (navigating) return;
        navigating = true;
        document.querySelectorAll('video').forEach(suspendVideo);
        notice.hidden = true;
        const button = form.querySelector('button');
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
                signal: AbortSignal.timeout(15000),
            });
            if (!response.ok) throw new Error(response.status === 419 ? 'Sesi halaman sudah berakhir. Muat ulang halaman ini lalu coba lagi.' : 'Perjalanan belum bisa dilanjutkan. Silakan coba lagi.');
            const result = await response.json();
            if (form.hasAttribute('data-story-restart')) {
                remember.remove('opening');
                remember.remove('video-index');
                remember.remove('videos-finished');
            }
            await navigate(result.url);
        } catch (error) {
            navigating = false;
            button.disabled = false;
            veil.classList.remove('is-covering');
            showError(error.name === 'TimeoutError' || error.name === 'TypeError' ? 'Koneksi terputus atau terlalu lambat. Coba lagi saat koneksi tersedia.' : error.message);
            document.querySelectorAll('.video-card:not([hidden]) video').forEach(restoreVideo);
        } finally {
            button.removeAttribute('aria-busy');
        }
    });
});
document.querySelectorAll('.story-nav a, .text-link').forEach((link) => {
    link.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
        event.preventDefault();
        if (navigating || link.href === window.location.href) return;
        navigating = true;
        navigate(link.href);
    });
});
const opening = document.querySelector('[data-opening]');
if (opening) {
    const messages = [...opening.querySelectorAll('[data-opening-message]')];
    const trigger = opening.querySelector('[data-opening-trigger]');
    const birthday = opening.querySelector('[data-birthday-message]');
    const progress = opening.querySelector('.opening-progress');

    const saved = Number(remember.get('opening')) || 0;
    let current = Math.min(messages.length, Math.max(0, Math.trunc(saved)));
    let switching = false;
    function renderOpening(focus = false) {
        const last = current === messages.length;
        messages.forEach((message, index) => { message.hidden = index !== current; });
        trigger.hidden = last;
        progress.hidden = last;
        birthday.hidden = !last;
        if (!last) {
            trigger.setAttribute('aria-label', messages[current].textContent + '. Sentuh untuk membaca pesan berikutnya');
        } else if (focus) {
            birthday.querySelector('button').focus({ preventScroll: true });
        }
    }
    renderOpening();
    trigger.addEventListener('click', async () => {
        if (switching || current >= messages.length) return;
        switching = true;
        trigger.classList.add('leaving');
        await pause(350);
        current += 1;
        remember.set('opening', current);
        renderOpening(true);
        trigger.classList.remove('leaving');
        await pause(450);
        switching = false;
    });
}
const gallery = document.querySelector('[data-video-stack]');
if (gallery) {
    const cards = [...gallery.querySelectorAll('[data-video-id]')];
    const ending = document.querySelector('[data-video-ending]');
    const previous = gallery.querySelector('[data-video-prev]');
    const next = gallery.querySelector('[data-video-next]');
    const counter = gallery.querySelector('[data-video-counter]');
    let index = Math.min(cards.length - 1, Math.max(0, Number(remember.get('video-index')) || 0));
    let finished = remember.get('videos-finished') === 'true';
    function renderVideo(autoplay = false) {
        cards.forEach((card, position) => {
            const video = card.querySelector('video');
            card.hidden = position !== index;
            if (position !== index) suspendVideo(video);
            else {
                restoreVideo(video);
                if (autoplay) video.play().catch(() => { /* Native controls remain available if autoplay is blocked. */ });
            }
        });
        previous.disabled = index <= 0 && !finished;
        next.disabled = finished;
        counter.textContent = `${String(index + 1).padStart(2, '0')} / ${String(cards.length).padStart(2, '0')}`;
        next.setAttribute('aria-label', index === cards.length - 1 ? 'Buka pesan setelah kenangan terakhir' : 'Video berikutnya');
        ending.hidden = !finished;
        gallery.classList.toggle('is-finished', finished);
        remember.set('video-index', index);
        remember.set('videos-finished', finished);
    }
    if (cards.length) {
        gallery.querySelector('.video-navigation').hidden = false;
        renderVideo();
        next.addEventListener('click', () => {
            if (index === cards.length - 1) {
                finished = true;
                cards[index].querySelector('video').pause();
                renderVideo();
                const destination = document.querySelector('.photo-world') || ending;
                destination.scrollIntoView({ behavior: reducedMotion.matches ? 'instant' : 'smooth', block: 'center' });
                destination.focus({ preventScroll: true });
            } else {
                index += 1;
                renderVideo(true);
            }
        });
        previous.addEventListener('click', () => {
            if (finished) finished = false;
            else index = Math.max(0, index - 1);
            renderVideo(true);
        });
    }
    cards.forEach((card) => {
        const video = card.querySelector('video');
        const source = video.querySelector('source');
        const errorLabel = card.querySelector('.media-error');
        function reportError() {
            if (source?.hasAttribute('src') && !card.hidden) errorLabel.hidden = false;
        }
        video.addEventListener('error', reportError);
        source?.addEventListener('error', reportError);
        video.addEventListener('loadeddata', () => { errorLabel.hidden = true; });
        video.addEventListener('play', () => {
            cards.forEach((other) => { if (other !== card) other.querySelector('video').pause(); });
        });
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) cards.forEach((card) => card.querySelector('video').pause());
    });
}
const reveals = document.querySelectorAll('.timeline-entry, .ring-section, .birthday-note');
if ('IntersectionObserver' in window && !reducedMotion.matches) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
        });
    }, { threshold: 0.08 });
    reveals.forEach((element) => { element.classList.add('reveal'); observer.observe(element); });
}
