import '../css/chapters.css';
import '../css/passcode.css';
import { setupPasscode } from './passcode';
import { setupStoryMusic } from './story-music';
import { burst, initializeMotion } from './story-motion';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const pause = (duration) => new Promise((resolve) => setTimeout(resolve, reducedMotion.matches ? 0 : duration));
const remember = {
    get(key) { try { return sessionStorage.getItem(`harsa.${key}`); } catch { return null; } },
    set(key, value) { try { sessionStorage.setItem(`harsa.${key}`, String(value)); } catch { /* The journey also works without browser storage. */ } },
    remove(key) { try { sessionStorage.removeItem(`harsa.${key}`); } catch { /* Browser storage is optional. */ } },
};
const music = setupStoryMusic(remember);
const veil = document.querySelector('.transition-veil');
const notice = document.querySelector('.journey-error');
let navigating = false;
let pageController;
let currentPath = location.pathname;
const nextPaint = () => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)));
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
async function loadStory(url) {
    const response = await fetch(url, { signal: AbortSignal.timeout(20000) });
    if (!response.ok) throw new Error('Halaman belum bisa dimuat.');
    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
    if (!page.querySelector('#main-content') || !page.body.dataset.page) {
        throw new Error('Halaman cerita tidak tersedia.');
    }
    // Prepare the next page offscreen so its photos can load during the bloom.
    const content = document.createDocumentFragment();
    content.append(...page.querySelectorAll('.story-nav, #main-content, .story-footer'));
    for (const image of content.querySelectorAll('.journey-portrait img, .final-photo, .gift-photo img')) {
        image.loading = 'eager';
    }
    return { page, content };
}

async function waitForFirstFrame() {
    const ready = [];
    for (const image of document.querySelectorAll('main img')) {
        if (image.getBoundingClientRect().top < innerHeight) {
            image.loading = 'eager';
            ready.push(image.decode());
        }
    }
    ready.push(document.fonts.ready);
    const video = document.querySelector('.video-card:not([hidden]) video');
    if (video && video.readyState < 2 && !video.error) {
        video.preload = 'auto';
        ready.push(new Promise(resolve => {
            video.addEventListener('loadeddata', resolve, { once: true });
            video.addEventListener('error', resolve, { once: true });
        }));
    }
    // A stalled media request must not block the story indefinitely.
    await Promise.race([Promise.allSettled(ready), pause(8000)]);
    await nextPaint();
}

function replaceStory({ page, content }, url) {
    pageController.abort();
    document.querySelectorAll('video').forEach(suspendVideo);
    document.title = page.title;
    for (const name of ['theme-color', 'csrf-token']) {
        const selector = 'meta[name="' + name + '"]';
        document.querySelector(selector).content = page.querySelector(selector).content;
    }
    document.body.dataset.page = page.body.dataset.page;
    document.body.dataset.theme = page.body.dataset.theme;
    document.querySelectorAll('.story-nav, #main-content, .story-footer').forEach(node => node.remove());
    veil.before(content);
    history.pushState({ story: true }, '', url);
    window.scrollTo({ top: 0, behavior: 'instant' });
    mountStory();
    document.querySelector('#main-content').focus({ preventScroll: true });
}

function startBloom(destination) {
    if (reducedMotion.matches) return null;
    const controller = new AbortController();
    veil.dataset.effect = 'bloom';
    veil.classList.add('is-covering');
    notice.hidden = true;
    document.querySelectorAll('video').forEach(video => video.pause());
    return {
        covered: burst(veil, destination, controller.signal).catch(() => null),
        cancel: () => controller.abort(),
    };
}

async function navigate(url, bloom) {
    const [page, fade] = await Promise.all([
        loadStory(url).catch(() => null),
        bloom?.covered,
    ]);
    if (!page || (bloom && !fade)) {
        window.location.assign(url);
        return;
    }
    try {
        await nextPaint();
        replaceStory(page, url);
        if (fade) {
            await waitForFirstFrame();
            await fade();
        }
    } catch {
        window.location.replace(url);
        return;
    }
    veil.classList.remove('is-covering');
    navigating = false;
}

window.addEventListener('popstate', () => {
    if (location.pathname !== currentPath) window.location.reload();
});
function mountStory() {
    currentPath = location.pathname;
    pageController = new AbortController();
    const { signal } = pageController;
    initializeMotion(signal);
    music?.mix();
    const lines = document.querySelectorAll('.final-copy h1 span');
    if (lines.length > 1) {
        let current = 0;
        const timer = setInterval(() => {
            lines[current].setAttribute('aria-hidden', 'true');
            current = (current + 1) % lines.length;
            lines[current].setAttribute('aria-hidden', 'false');
        }, 5000);
        signal.addEventListener('abort', () => clearInterval(timer));
    }
    const storyForms = document.querySelectorAll('[data-story-advance], [data-story-restart]');
    const codeForm = document.querySelector('#opening-code');
    const passcode = codeForm && setupPasscode(codeForm, signal);
    if (!reducedMotion.matches) {
        import('./flower-bomb/player')
            .then(({ prepare }) => prepare(storyForms[0]?.dataset.storyAdvance || 'opening'))
            .catch(() => { /* Retry on demand when the visitor clicks. */ });
    }
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            navigating = false;
            veil.removeAttribute('style');
            veil.querySelector('.petals').removeAttribute('style');
            veil.querySelector('.petals').replaceChildren();
            veil.classList.remove('is-covering');
            passcode?.reset();
            storyForms.forEach(form => form.removeAttribute('aria-busy'));
            storyForms.forEach(form => { if (form !== codeForm) form.querySelector('button').disabled = false; });
            document.querySelectorAll('.video-card:not([hidden]) video').forEach(restoreVideo);
        }
    }, { signal });
    storyForms.forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (navigating) return;
            navigating = true;
            const destination = form.dataset.storyAdvance || 'opening';
            const needsCode = form === codeForm;
            const restarting = form.hasAttribute('data-story-restart');
            if (restarting) music?.fadeOut();
            let bloom = needsCode ? null : startBloom(destination);
            notice.hidden = true;
            const button = form.querySelector('button[type="submit"]');
            if (button) button.disabled = true;
            if (needsCode) passcode.checking();
            form.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                    signal: AbortSignal.timeout(15000),
                });
                if (needsCode && response.status === 422) throw new Error((await response.json()).message);
                if (!response.ok) throw new Error(response.status === 419 ? 'Sesi halaman sudah berakhir. Muat ulang halaman ini lalu coba lagi.' : 'Perjalanan belum bisa dilanjutkan. Silakan coba lagi.');
                const result = await response.json();
                if (needsCode) bloom = startBloom(destination);
                if (restarting) {
                    remember.remove('opening');
                    remember.remove('video-index');
                    remember.remove('videos-finished');
                }
                await navigate(result.url, bloom);
                if (restarting) music?.finishRestart(true);
            } catch (error) {
                if (restarting) music?.finishRestart(false);
                bloom?.cancel();
                navigating = false;
                if (button) button.disabled = false;
                veil.classList.remove('is-covering');
                const message = error.name === 'TimeoutError' || error.name === 'TypeError' ? 'Koneksi terputus atau terlalu lambat. Coba lagi saat koneksi tersedia.' : error.message;
                if (needsCode) passcode.reset(message);
                else showError(message);
                document.querySelectorAll('.video-card:not([hidden]) video').forEach(restoreVideo);
            } finally {
                form.removeAttribute('aria-busy');
            }
        });
    });
    document.querySelectorAll('.story-nav a, .text-link').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
            event.preventDefault();
            if (navigating || link.href === window.location.href) return;
            navigating = true;
            const destination = new URL(link.href).pathname.split('/').filter(Boolean).pop() || 'opening';
            navigate(link.href, startBloom(destination));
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
        let finished = index === cards.length - 1 && remember.get('videos-finished') === 'true';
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
            const frame = gallery.querySelector('.gold-frame');
            let swipe;
            frame.addEventListener('touchstart', (event) => {
                const touch = event.touches[0];
                const bounds = cards[index].querySelector('video').getBoundingClientRect();
                // Keep horizontal seeking on the native video controls.
                swipe = event.touches.length === 1 && touch.clientY < bounds.bottom - 60 ? touch : null;
            }, { passive: true });
            frame.addEventListener('touchend', (event) => {
                if (!swipe) return;
                const dx = event.changedTouches[0].clientX - swipe.clientX;
                const dy = event.changedTouches[0].clientY - swipe.clientY;
                swipe = null;
                if (Math.abs(dx) < 50 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
                if (dx > 0) previous.click();
                else if (index < cards.length - 1) next.click();
            }, { passive: true });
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
        }, { signal });
    }
    const reveals = document.querySelectorAll('.timeline-entry, .ring-section, .birthday-note');
    if ('IntersectionObserver' in window && !reducedMotion.matches) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
            });
        }, { threshold: 0.08 });
        signal.addEventListener('abort', () => observer.disconnect());
        reveals.forEach((element) => { element.classList.add('reveal'); observer.observe(element); });
    }
}

mountStory();
