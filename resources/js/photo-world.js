import * as THREE from 'three';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';
import gsap from 'gsap';

export function mountAlbum(section) {
    const { count, columns, rows } = JSON.parse(section.dataset.album);
    const order = Array.from({ length: count }, (_, index) => index);
    for (let i = count - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [order[i], order[j]] = [order[j], order[i]];
    }

    function photo(index) {
        const tile = document.createElement('div');
        tile.style.backgroundImage = 'url("' + section.dataset.sheet + '")';
        tile.style.backgroundSize = columns * 100 + '% ' + rows * 100 + '%';
        tile.style.backgroundPosition = (index % columns) * 100 / Math.max(1, columns - 1) + '% ' +
            Math.floor(index / columns) * 100 / Math.max(1, rows - 1) + '%';
        return tile;
    }

    const reduce = matchMedia('(prefers-reduced-motion: reduce)');
    mountGlobe(section.querySelector('.globe-stage'), section.dataset.sheet, order, columns, rows, reduce);
    const strips = [...section.querySelectorAll('.photo-strip')];
    strips.forEach((strip, row) => {
        const photos = order.filter((_, i) => i % strips.length === row);
        if (!photos.length) { strip.hidden = true; return; }
        for (let copy = 0; copy < 2; copy++) {
            photos.forEach(index => strip.append(photo(index)));
        }
        const first = strip.children[0];
        const repeat = strip.children[photos.length];
        const cycle = () => repeat.offsetLeft - first.offsetLeft;
        const direction = strip.dataset.direction === 'kanan' ? -1 : 1;
        strip.scrollLeft = direction < 0 ? cycle() : 0;
        let visible = false, held = false, drag, fraction = 0, resume = 0;
        new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; }).observe(strip);
        strip.onpointerdown = event => {
            held = true;
            if (event.pointerType === 'mouse') {
                strip.setPointerCapture(event.pointerId);
                drag = { x: event.clientX, left: strip.scrollLeft };
            }
        };
        strip.onpointermove = event => { if (drag) strip.scrollLeft = drag.left + drag.x - event.clientX; };
        strip.onpointerup = strip.onpointercancel = () => { held = false; drag = null; resume = performance.now() + 1500; };
        strip.onwheel = () => { resume = performance.now() + 1500; };
        gsap.ticker.add((_, elapsed) => {
            if (!visible || document.hidden || reduce.matches || held || strip.matches(':focus-visible') || performance.now() < resume) return;
            fraction += Math.min(50, elapsed) * 0.028;
            if (fraction < 1) return;
            const length = cycle();
            if (length > 0) strip.scrollLeft = (strip.scrollLeft + direction * Math.floor(fraction) + length) % length;
            fraction %= 1;
        });
    });
}

async function mountGlobe(stage, sheet, order, columns, rows, reduced) {
    let renderer, texture;
    try {
        renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
        texture = await new THREE.TextureLoader().loadAsync(sheet);
    } catch {
        renderer?.dispose();
        stage.hidden = true;
        return;
    }
    texture.colorSpace = THREE.SRGBColorSpace;
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 12);
    camera.position.z = 3.65;
    const globe = new THREE.Group();
    scene.add(globe);
    const material = new THREE.MeshBasicMaterial({ map: texture });
    const weights = Array.from({ length: 9 }, (_, i) => Math.sin((i + 0.5) * Math.PI / 9));
    const total = weights.reduce((a, b) => a + b, 0);
    let used = 0, cumulative = 0;
    weights.forEach((weight, row) => {
        cumulative += weight;
        const tiles = Math.round(order.length * cumulative / total) - used;
        const patches = [];
        const phase = Math.random() * Math.PI * 2;
        for (let i = 0; i < tiles; i++) {
            const index = order[used++];
            const step = Math.PI * 2 / tiles;
            const height = (Math.PI - 0.18) / 9;
            const patch = new THREE.SphereGeometry(1, 9, 7, phase + i * step, step * 0.94, 0.09 + row * height, height - 0.024);
            const uv = patch.attributes.uv;
            for (let k = 0; k < uv.count; k++) {
                uv.setXY(k, (index % columns + 0.015 + uv.getX(k) * 0.97) / columns,
                    1 - (Math.floor(index / columns) + 0.985 - uv.getY(k) * 0.97) / rows);
            }
            patches.push(patch);
        }
        if (!patches.length) return;
        const band = new THREE.Mesh(mergeGeometries(patches), material);
        patches.forEach(patch => patch.dispose());
        globe.add(band);
        if (!reduced.matches) gsap.from(band.scale, { x: 0.75, y: 0.15, z: 0.75, duration: 1.1, delay: (9 - row) * 0.08 });
    });
    globe.rotation.set(0.16, -0.6, 0);
    renderer.setPixelRatio(Math.min(devicePixelRatio, 1.75));
    stage.append(renderer.domElement);
    stage.tabIndex = 0;
    stage.setAttribute('aria-label', 'Putar globe dengan menggeser atau menekan tombol panah');
    new ResizeObserver(() => renderer.setSize(stage.clientWidth, stage.clientWidth)).observe(stage);
    let pointer, velocity = 0, previousScroll = scrollY, visible = false;
    stage.onpointerdown = event => {
        stage.setPointerCapture(event.pointerId);
        pointer = { x: event.clientX, y: event.clientY };
        velocity = 0;
    };
    stage.onpointermove = event => {
        if (!pointer) return;
        const dx = event.clientX - pointer.x;
        globe.rotation.y += dx * 0.009;
        globe.rotation.x = THREE.MathUtils.clamp(globe.rotation.x + (event.clientY - pointer.y) * 0.006, -1.1, 1.1);
        velocity = THREE.MathUtils.clamp(dx * 0.24, -4, 4);
        pointer = { x: event.clientX, y: event.clientY };
    };
    stage.onpointerup = stage.onpointercancel = () => { pointer = null; };
    stage.onkeydown = event => {
        if (!['ArrowRight', 'ArrowLeft'].includes(event.key)) return;
        event.preventDefault();
        globe.rotation.y += event.key === 'ArrowRight' ? 0.22 : -0.22;
    };
    new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; }).observe(stage);
    addEventListener('scroll', () => {
        if (visible && !reduced.matches) velocity = THREE.MathUtils.clamp(velocity + (scrollY - previousScroll) * 0.005, -4, 4);
        previousScroll = scrollY;
    }, { passive: true });
    let last = performance.now();
    renderer.setAnimationLoop(now => {
        const dt = Math.min(0.05, (now - last) / 1000);
        last = now;
        if (!visible || document.hidden) return;
        if (!pointer && !reduced.matches) {
            globe.rotation.y += (0.09 + velocity) * dt;
            velocity *= Math.exp(-3 * dt);
        }
        renderer.render(scene, camera);
    });
}
