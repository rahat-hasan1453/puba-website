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

// Committee pattern: when the section scrolls in, copies of the three programme icons
// from the section above fly over and land on their piece of the pattern, then the frame
// draws itself around them. Runs once; skipped when the pattern is hidden (small screens).
(() => {
    const svg = document.querySelector('.h-pattern');
    const section = document.querySelector('.h-committee');
    if (!svg || !section || calm || !svg.getBoundingClientRect().width) return;

    const W = 512.235; // the pattern's viewBox width
    // For each programme: the part of its icon that becomes the piece (icon units), and the piece
    // in the pattern (pattern units). The icon is scaled so the two match in width.
    const pieces = {
        navy: { part: '.p-b', from: [68.7, 18, 65.7, 60], to: [142.7, 204.9, 80.5, 80.5] },     // the four linked circles
        amber: { part: '.p-e', from: [36.55, 10, 112.6, 27], to: [284, 204.9, 92.9, 87.8] },    // the rising steps
        green: { part: '.p-w', from: [11.95, 12, 206.1, 72], to: [0, 347.6, 479.3, 87.8] },      // the diamond and branches
    };

    svg.classList.add('wait');
    svg.querySelectorAll('.p-frame path').forEach((p, i) => p.style.setProperty('--d', `${0.12 * i}s`));

    function build() {
        const box = svg.getBoundingClientRect();
        const k = box.width / W;
        let i = 0;
        for (const [tone, piece] of Object.entries(pieces)) {
            const icon = document.querySelector(`[data-fly="${tone}"]`);
            const part = svg.querySelector(piece.part);
            const delay = 150 * i++;
            if (!icon) { part.style.opacity = 1; continue; }

            const r = icon.getBoundingClientRect();
            const u = r.width / parseFloat(icon.getAttribute('width')); // screen px per icon unit
            const [fx, fy, fw, fh] = piece.from, [tx, ty, tw, th] = piece.to;
            // centre of the icon's part and of the target piece, in page pixels
            const sx = r.left + (fx + fw / 2) * u, sy = r.top + (fy + fh / 2) * u;
            const ex = box.left + (tx + tw / 2) * k, ey = box.top + (ty + th / 2) * k;
            const scale = (tw * k) / (fw * u);

            const fly = icon.cloneNode(true);
            fly.removeAttribute('data-fly');
            fly.removeAttribute('class'); // drop .drawn/.build so the copy shows fully drawn
            fly.classList.add('h-flier');
            Object.assign(fly.style, {
                left: `${r.left + scrollX}px`, top: `${r.top + scrollY}px`, width: `${r.width}px`, height: `${r.height}px`,
                transformOrigin: `${sx - r.left}px ${sy - r.top}px`,
            });
            document.body.appendChild(fly);

            const move = `translate(${ex - sx}px, ${ey - sy}px) scale(${scale})`;
            fly.animate([
                { transform: 'none', opacity: 0, filter: 'none' },
                { opacity: 1, offset: 0.12 },
                { transform: move, opacity: 1, filter: 'brightness(0)', offset: 0.85 },
                { transform: move, opacity: 0, filter: 'brightness(0)' },
            ], { duration: 1400, delay, easing: 'cubic-bezier(.6,0,.25,1)', fill: 'both' })
                .finished.then(() => fly.remove());
            // the real piece fades in as its copy lands
            setTimeout(() => { part.style.opacity = 1; }, delay + 1100);
        }
        // then the frame draws itself around the three pieces
        setTimeout(() => svg.classList.add('built'), 1250);
    }

    const io = new IntersectionObserver((en) => {
        if (!en[0].isIntersecting) return;
        io.disconnect();
        build();
    }, { rootMargin: '0px 0px -35% 0px' });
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
