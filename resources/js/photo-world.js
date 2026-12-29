import gsap from 'gsap';

export function mountAlbum(section, signal) {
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
    mountPhotoSphere(section.querySelector('.photo-sphere'), order.slice(0, 20).map(photo), reduce, signal);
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
        const observer = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; });
        observer.observe(strip);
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
        function moveStrip(_, elapsed) {
            if (!visible || document.hidden || reduce.matches || held || strip.matches(':focus-visible') || performance.now() < resume) return;
            fraction += Math.min(50, elapsed) * 0.028;
            if (fraction < 1) return;
            const length = cycle();
            if (length > 0) strip.scrollLeft = (strip.scrollLeft + direction * Math.floor(fraction) + length) % length;
            fraction %= 1;
        }
        gsap.ticker.add(moveStrip);
        signal.addEventListener('abort', () => {
            observer.disconnect();
            gsap.ticker.remove(moveStrip);
        });
    });
}

function mountPhotoSphere(stage, photos, reduced, signal) {
    stage.append(...photos);
    const goldenAngle = Math.PI * (3 - Math.sqrt(5));
    const points = photos.map((_, i) => {
        const y = (2 * i + 1) / photos.length - 1;
        const ring = Math.sqrt(1 - y * y);
        return { x: Math.cos(i * goldenAngle) * ring, y, z: Math.sin(i * goldenAngle) * ring };
    });
    let yaw = 0, pitch = 0, speed = 0, pointer, auto = true, radius = 0;
    function draw() {
        const cy = Math.cos(yaw), sy = Math.sin(yaw);
        const cp = Math.cos(pitch), sp = Math.sin(pitch);
        points.forEach((point, i) => {
            const x = point.x * cy + point.z * sy;
            const depth = point.z * cy - point.x * sy;
            const y = point.y * cp - depth * sp;
            const z = point.y * sp + depth * cp;
            const scale = 1 / (1 - z * .17);
            const tile = photos[i];
            tile.style.transform = 'translate(-50%, -50%) translate(' + x * radius * scale + 'px,' + -y * radius * scale + 'px) scale(' + scale + ')';
            tile.style.zIndex = Math.round(100 + z * 99);
        });
    }
    const resize = new ResizeObserver(() => {
        radius = Math.min(250, stage.clientWidth / 2 - 24 - (photos[0]?.offsetWidth || 0) / 2);
        draw();
    });
    resize.observe(stage);
    function spin(_, elapsed) {
        if (reduced.matches || pointer || document.hidden) return;
        const frames = Math.min(50, elapsed) / (1000 / 60);
        speed *= Math.pow(.94, frames);
        if (!auto && Math.abs(speed) < .0001) return;
        yaw += frames * (auto ? .001 : speed);
        draw();
    }
    const observer = new IntersectionObserver(([entry]) => {
        if (signal.aborted) return;
        if (entry.isIntersecting) gsap.ticker.add(spin);
        else gsap.ticker.remove(spin);
    });
    observer.observe(stage);
    signal.addEventListener('abort', () => {
        resize.disconnect();
        observer.disconnect();
        gsap.ticker.remove(spin);
    });
    stage.onpointerdown = event => {
        stage.setPointerCapture(event.pointerId);
        pointer = { x: event.clientX, y: event.clientY };
        auto = false;
        speed = 0;
    };
    stage.onpointermove = event => {
        if (!pointer) return;
        speed = Math.max(-.05, Math.min(.05, (event.clientX - pointer.x) * .006));
        yaw += speed;
        pitch += (event.clientY - pointer.y) * .006;
        pointer = { x: event.clientX, y: event.clientY };
        draw();
    };
    stage.onpointerup = stage.onpointercancel = () => { pointer = null; };
    stage.onkeydown = event => {
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        auto = false;
        speed = 0;
        yaw += event.key === 'ArrowRight' ? .18 : -.18;
        draw();
    };
}
