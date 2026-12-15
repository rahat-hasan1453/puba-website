// Homepage interactions (Figma: PUBA-Website › Homepage v2, 275:25287).

// Blood search: there is no donor search backend yet, so stay on the page.
// TODO: point the form at the donor search once it exists.
document.getElementById('blood')?.addEventListener('submit', (e) => e.preventDefault());

// Committee: the chosen person swaps places with whoever is in the large frame
(() => {
    const people = [...document.querySelectorAll('.h-person')];
    const says = document.querySelectorAll('.h-message');
    const dots = document.querySelectorAll('.h-dots button');
    function speak(i) {
        const now = people.findIndex((p) => p.dataset.slot === '0');
        if (i === now) return;
        people[now].dataset.slot = people[i].dataset.slot;
        people[i].dataset.slot = '0';
        people.forEach((p, n) => {
            p.setAttribute('aria-pressed', n === i);
            dots[n]?.setAttribute('aria-pressed', n === i);
            says[n]?.classList.toggle('on', n === i);
        });
    }
    people.forEach((p, i) => {
        p.addEventListener('click', () => speak(i));
        dots[i]?.addEventListener('click', () => speak(i));
    });
})();

// Events carousel: arrows scroll one poster at a time; drag to scroll with a mouse
(() => {
    const track = document.getElementById('event-track');
    const prev = document.querySelector('.h-prev');
    const next = document.querySelector('.h-next');
    if (!track || !prev || !next) return;

    const step = () => {
        const card = track.querySelector('.h-poster');
        return card ? card.offsetWidth + parseFloat(getComputedStyle(track).columnGap || 20) : 460;
    };
    const update = () => {
        const max = track.scrollWidth - track.clientWidth - 2;
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= max;
    };
    prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
    track.addEventListener('scroll', update, { passive: true });
    addEventListener('resize', update);
    update();

    let down = false, x = 0, left = 0;
    track.addEventListener('pointerdown', (e) => {
        if (e.pointerType !== 'mouse' || e.target.closest('a,button')) return;
        down = true; x = e.clientX; left = track.scrollLeft;
        track.style.scrollSnapType = 'none';
        track.setPointerCapture(e.pointerId);
    });
    track.addEventListener('pointermove', (e) => {
        if (!down) return;
        track.scrollLeft = left - (e.clientX - x);
    });
    ['pointerup', 'pointercancel'].forEach((t) => track.addEventListener(t, () => {
        if (!down) return;
        down = false;
        track.style.scrollSnapType = '';
    }));
})();

const calm = matchMedia('(prefers-reduced-motion:reduce)').matches;

// Membership background video. The clip does not end where it starts, so two copies
// cross-fade into one another and the loop has no visible cut. Plays only while on screen.
(() => {
    const box = document.querySelector('.h-member-in');
    const vids = box ? [...box.querySelectorAll('.h-member-video')] : [];
    if (vids.length < 2 || calm) return;
    const FADE = 2; // cross-fade length, in seconds
    let cur = 0, fading = false, raf = 0;
    box.style.setProperty('--fade', FADE + 's');
    vids.forEach((v) => { v.preload = 'auto'; });
    const play = (v) => v.play()?.catch(() => {});
    vids[0].addEventListener('playing', () => vids[0].classList.add('top', 'show'), { once: true });

    function swap() {
        const out = vids[cur], next = vids[1 - cur];
        fading = true;
        next.currentTime = 0;
        play(next);
        out.classList.remove('top');
        next.classList.add('top');
        requestAnimationFrame(() => next.classList.add('show'));
        setTimeout(() => {
            // the outgoing copy is hidden underneath now: drop it without a fade
            out.style.transition = 'none';
            out.classList.remove('show');
            out.pause();
            void out.offsetWidth;
            out.style.transition = '';
            cur = 1 - cur;
            fading = false;
        }, FADE * 1000 + 100);
    }
    function watch() {
        raf = requestAnimationFrame(watch);
        const v = vids[cur];
        if (!fading && v.duration && v.duration - v.currentTime <= FADE + 0.25) swap();
    }
    new IntersectionObserver((en) => {
        cancelAnimationFrame(raf);
        if (en[0].isIntersecting) {
            play(vids[cur]);
            if (fading) play(vids[1 - cur]);
            raf = requestAnimationFrame(watch);
        } else {
            vids.forEach((v) => v.pause());
        }
    }, { threshold: 0.1 }).observe(box);
})();

// Committee pattern: the three programme icons crumble into dust, the dust drifts down and
// gathers into their pieces of the pattern, then the frame draws itself around them.
// Drawn on one viewport-sized canvas. Runs once; skipped when the pattern is hidden (small screens).
(() => {
    const svg = document.querySelector('.h-pattern');
    const section = document.querySelector('.h-committee');
    if (!svg || !section || calm || !svg.getBoundingClientRect().width) return;

    const W = 512.235; // the pattern's viewBox width
    const pieces = { navy: '.p-b', amber: '.p-e', green: '.p-w' };
    const SHAPES = 'path, circle, ellipse, line, polyline, polygon, rect';
    const ease = (u) => (u < 0.5 ? 4 * u * u * u : 1 - (-2 * u + 2) ** 3 / 2);
    const clamp = (v) => Math.min(Math.max(v, 0), 1);
    const SWEEP = 0.8; // seconds for one icon to crumble from edge to edge

    svg.classList.add('wait');
    svg.querySelectorAll('.p-frame path').forEach((p, i) => p.style.setProperty('--d', `${0.12 * i}s`));

    // `count` points spread evenly along the line work under `root`, in its own units
    function sample(root, count) {
        const shapes = [...root.querySelectorAll(SHAPES)];
        const lengths = shapes.map((s) => s.getTotalLength());
        const step = lengths.reduce((a, b) => a + b, 0) / count;
        const points = [];
        let at = step / 2, start = 0;
        shapes.forEach((shape, i) => {
            for (; at < start + lengths[i]; at += step) points.push(shape.getPointAtLength(at - start));
            start += lengths[i];
        });
        return points;
    }

    const rgb = (color) => (color.match(/[\d.]+/g) || [0, 0, 0]).slice(0, 3).map(Number);

    // One dot per step of target line: where it starts (on the icon), where it lands, when it leaves
    function makeDust() {
        const box = svg.getBoundingClientRect();
        const k = box.width / W;
        const found = Object.entries(pieces)
            .map(([tone, sel]) => ({ icon: document.querySelector(`svg[data-fly="${tone}"]`), part: svg.querySelector(sel) }));
        return found.map(({ icon, part }, n) => {
            if (!icon) return { part, dots: [], end: 0 };
            const r = icon.getBoundingClientRect();
            const view = icon.viewBox.baseVal;
            const u = r.width / view.width;
            const length = [...part.querySelectorAll(SHAPES)].reduce((a, s) => a + s.getTotalLength(), 0);
            const count = Math.round((length * k) / 1.5);
            const byX = (a, b) => a.x - b.x;
            const from = sample(icon, count).sort(byX), to = sample(part, count).sort(byX);
            const line = icon.querySelector(SHAPES);
            const ink = rgb(getComputedStyle(line).stroke);
            // a few colour steps from the icon's ink to the pattern's black
            const shades = Array.from({ length: 8 }, (_, i) => `rgb(${ink.map((c) => Math.round(c * (1 - i / 7))).join(' ')})`);

            let end = 0;
            const dots = to.map((t, i) => {
                const f = from[Math.floor((i * from.length) / to.length)];
                const across = f.x / view.width;
                // the icon crumbles from its right edge to its left
                const start = 0.1 + n * 0.18;
                const leave = start + (1 - across) * SWEEP + Math.random() * 0.12;
                const fly = 1.35 + Math.random() * 0.45;
                end = Math.max(end, leave + fly);
                return {
                    x0: r.left + f.x * u, y0: r.top + f.y * u + scrollY,
                    x1: box.left + t.x * k, y1: box.top + t.y * k + scrollY,
                    leave, fly,
                    ax: (Math.random() - 0.25) * 130, ay: -20 - Math.random() * 70,
                    phase: Math.random() * 6.283, size: 1.8 + Math.random() * 1.2,
                };
            });
            return { part, icon, dots, shades, end, start: 0.1 + n * 0.18 };
        });
    }

    function build() {
        const groups = makeDust();
        const canvas = document.createElement('canvas');
        canvas.className = 'h-dust';
        canvas.setAttribute('aria-hidden', 'true');
        const ctx = canvas.getContext('2d');
        const fit = () => {
            const dpr = Math.min(devicePixelRatio || 1, 1.5);
            canvas.width = document.documentElement.clientWidth * dpr;
            canvas.height = innerHeight * dpr;
            canvas.style.width = `${document.documentElement.clientWidth}px`;
            canvas.style.height = `${innerHeight}px`;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        };
        fit();
        addEventListener('resize', fit);
        document.body.appendChild(canvas);

        const total = Math.max(...groups.map((g) => g.end));
        let t = 0, last = null, framed = false;

        function frame(now) {
            // capped step: a busy frame or a background tab never makes the dust jump
            if (last !== null) t += Math.min(now - last, 50) / 1000;
            last = now;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const edge = section.getBoundingClientRect().top + scrollY; // the pattern is clipped here

            groups.forEach((g) => {
                const landed = t >= g.end;
                if (landed) g.part.style.opacity = 1;
                const out = 1 - clamp((t - g.end) / 0.45); // cross-fade into the real lines
                // the icon on its card wears away from the right, just ahead of its dust
                const gone = clamp((t - g.start) / SWEEP);
                if (g.icon && gone > 0) g.icon.style.clipPath = `inset(-10% ${gone >= 1 ? 110 : gone * 100}% -10% -10%)`;
                if (!out) return;
                // dots of one shade and strength are filled together: far cheaper than one by one
                const batches = new Map();
                g.dots.forEach((d) => {
                    if (t < d.leave) return; // still part of the icon
                    const p = clamp((t - d.leave) / d.fly);
                    const e = ease(p);
                    const arc = Math.sin(Math.PI * p);
                    const x = d.x0 + (d.x1 - d.x0) * e + arc * (d.ax + Math.sin(d.phase + p * 7) * 14);
                    const y = d.y0 + (d.y1 - d.y0) * e + arc * (d.ay + Math.cos(d.phase + p * 6) * 12) - scrollY;
                    if (y < -4 || y > innerHeight + 4) return;
                    let alpha = out * (1 - 0.15 * arc);
                    if (d.y1 < edge) alpha *= 1 - p;
                    if (alpha <= 0.01) return;
                    const size = d.size * (1 - 0.15 * arc);
                    const key = Math.round(e * 7) * 10 + Math.ceil(alpha * 5);
                    let batch = batches.get(key);
                    if (!batch) batches.set(key, (batch = new Path2D()));
                    batch.rect(x - size / 2, y - size / 2, size, size);
                });
                batches.forEach((batch, key) => {
                    ctx.globalAlpha = (key % 10) / 5;
                    ctx.fillStyle = g.shades[Math.floor(key / 10)];
                    ctx.fill(batch);
                });
            });

            // the frame draws itself as the last dust settles
            if (!framed && t >= total - 0.7) {
                framed = true;
                svg.classList.add('built');
            }
            if (t < total + 0.5) {
                requestAnimationFrame(frame);
            } else {
                removeEventListener('resize', fit);
                canvas.remove();
                // the cards get their icons back
                groups.forEach(({ icon }) => {
                    if (!icon) return;
                    icon.style.clipPath = '';
                    icon.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 900, easing: 'ease-out' });
                });
            }
        }
        requestAnimationFrame(frame);
    }

    const io = new IntersectionObserver((en) => {
        if (!en[0].isIntersecting) return;
        io.disconnect();
        build();
    }, { rootMargin: '0px 0px -18% 0px' });
    io.observe(section);
})();

// Line icons (programme cards, hero stats): each img[data-draw] is swapped for its inline SVG
// so the strokes can draw themselves, one after another, as on the first homepage. They build
// once when scrolled into view, then again on hover or keyboard focus of their card.
document.querySelectorAll('img[data-draw]').forEach(async (img) => {
    let svg;
    try {
        const text = await (await fetch(img.src)).text();
        svg = new DOMParser().parseFromString(text, 'image/svg+xml').querySelector('svg');
    } catch { return; }
    if (!svg) return;
    svg.removeAttribute('style');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('focusable', 'false');
    svg.setAttribute('class', `${img.className} drawn`.trim());
    if (img.dataset.fly) svg.dataset.fly = img.dataset.fly;
    const paths = svg.querySelectorAll('path, circle, line, polyline, rect');
    paths.forEach((p, i) => {
        p.setAttribute('pathLength', '1');
        p.classList.add('ln');
        p.style.setProperty('--d', `${(i * 0.9) / paths.length}s`);
    });
    img.replaceWith(svg);
    if (calm) return;

    const build = () => {
        svg.classList.remove('build');
        void svg.getBoundingClientRect();
        svg.classList.add('build');
    };
    const card = svg.closest('.h-prog, .h-stats li') || svg.parentElement;
    card.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') build(); });
    card.addEventListener('focusin', (e) => { if (e.target.matches(':focus-visible')) build(); });
    const io = new IntersectionObserver((en) => {
        if (en[0].isIntersecting) { build(); io.disconnect(); }
    }, { threshold: 0.6 });
    io.observe(svg);
});
