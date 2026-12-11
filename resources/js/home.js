// Homepage interactions, ported from puba-homepage.html.
const calm = matchMedia('(prefers-reduced-motion:reduce)').matches;

// Hero background: the 40 blue bars drift up and down in a slow wave.
// The still image sits underneath, so nothing changes if this cannot run.
(() => {
    const box = document.querySelector('.hero-bg');
    const cv = document.createElement('canvas');
    const c = cv.getContext('2d');
    if (!box || calm || !c) return;
    const url = getComputedStyle(box).backgroundImage.slice(5, -2);
    const img = new Image();
    const N = 40, W = 1728, H = 1120, MOVE = 46, edge = [0];
    let t = 0, last = 0, raf = 0;
    for (let i = 1; i < N; i++) edge.push(Math.round(0.8 + 43.19 * i));
    edge.push(W);
    function frame(now) {
        raf = requestAnimationFrame(frame);
        if (now - last < 30) return; // about 30 frames a second is plenty for a slow drift
        t += Math.min(now - last, 50) / 1000;
        last = now;
        let ease = Math.min(t / 3, 1);
        ease = ease * ease * (3 - 2 * ease);
        for (let i = 0; i < N; i++) {
            const y = (Math.sin(t * 0.75 - i * 0.34) * 0.65 + Math.sin(t * 0.47 + i * 0.19) * 0.35) * MOVE * ease;
            const x = edge[i], w = edge[i + 1] - x, grow = MOVE * ease;
            c.drawImage(img, x, 0, w, H, x, y - grow, w, H + grow * 2);
        }
    }
    img.onload = () => {
        cv.width = W;
        cv.height = H;
        cv.setAttribute('aria-hidden', 'true');
        c.drawImage(img, 0, 0, W, H);
        box.appendChild(cv);
        new IntersectionObserver((en) => {
            cancelAnimationFrame(raf);
            if (en[0].isIntersecting) {
                last = performance.now();
                raf = requestAnimationFrame(frame);
            }
        }).observe(box);
    };
    img.src = url;
})();

// Blood video: plays slowly, only while on screen. Two copies take turns: before one
// reaches its end, the other starts from the beginning and fades in on top, so the
// loop never shows a cut. The still image stays if the file is missing.
// Looping background videos (blood support, membership card). Neither clip ends where it
// starts, so two copies of each cross-fade into one another and the loop has no visible cut.
function crossLoop(blood, sel, RATE, FADE) {
    // RATE: playback speed (0.5 = half speed); FADE: cross-fade length, in seconds of real time
    const vids = blood ? [...blood.querySelectorAll(sel)] : [];
    if (vids.length < 2 || calm) return;

    let cur = 0, fading = false, raf = 0;

    blood.style.setProperty('--fade', FADE + 's');
    vids.forEach((v) => { v.defaultPlaybackRate = RATE; v.playbackRate = RATE; });

    const play = (v) => { v.playbackRate = RATE; v.play()?.catch(() => {}); };

    vids[0].addEventListener('playing', () => {
        vids[0].classList.add('top', 'show');
        blood.classList.add('playing');
    }, { once: true });

    function swap() {
        const out = vids[cur], next = vids[1 - cur];
        fading = true;
        next.currentTime = 0;
        play(next);
        out.classList.remove('top');
        next.classList.add('top');
        requestAnimationFrame(() => next.classList.add('show'));
        setTimeout(() => {
            // the outgoing copy is now hidden underneath: drop it without a fade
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
        // seconds of real time left before this copy ends
        const left = (v.duration - v.currentTime) / RATE;
        if (!fading && v.duration && left <= FADE + 0.25) swap();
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
    }, { threshold: 0.1 }).observe(blood);
}
crossLoop(document.getElementById('blood'), '.blood-video', 0.5, 2);
crossLoop(document.querySelector('.member-in'), '.member-video', 1, 2);

// Programme icons: build on hover or keyboard focus, once on scroll for touch screens
document.querySelectorAll('.prog').forEach((card) => {
    const build = () => {
        card.classList.remove('build');
        void card.offsetWidth;
        card.classList.add('build');
    };
    card.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') build(); });
    card.addEventListener('focusin', (e) => { if (e.target.matches(':focus-visible')) build(); });
    if (matchMedia('(hover:none)').matches) {
        const o = new IntersectionObserver((en) => {
            if (en[0].isIntersecting) { build(); o.disconnect(); }
        }, { threshold: 0.6 });
        o.observe(card);
    }
});

// Committee: the chosen person swaps places with whoever is in the large frame
(() => {
    const people = [...document.querySelectorAll('.person')];
    const says = document.querySelectorAll('.message');
    const dots = document.querySelectorAll('.dots button');
    function speak(i) {
        const now = people.findIndex((p) => p.dataset.slot === '0');
        if (i === now) return;
        people[now].dataset.slot = people[i].dataset.slot;
        people[i].dataset.slot = '0';
        people.forEach((p, n) => {
            p.setAttribute('aria-pressed', n === i);
            dots[n].setAttribute('aria-pressed', n === i);
            says[n].classList.toggle('on', n === i);
        });
    }
    people.forEach((p, i) => {
        p.addEventListener('click', () => speak(i));
        dots[i]?.addEventListener('click', () => speak(i));
    });
})();

// Membership cards: drift and tilt towards the mouse, then ease back
(() => {
    const stage = document.querySelector('.member-in');
    if (!stage || calm) return;
    const front = stage.querySelector('.c-front'), back = stage.querySelector('.c-back');
    let tx = 0, ty = 0, cx = 0, cy = 0, raf = 0;
    const pose = (el, m, t) => {
        el.style.transform = `translate3d(${cx * m}px,${cy * m}px,0) rotateX(${-cy * t}deg) rotateY(${cx * t}deg)`;
    };
    function tick() {
        cx += (tx - cx) * 0.08;
        cy += (ty - cy) * 0.08;
        pose(front, 14, 4);
        pose(back, 6, 2);
        raf = Math.abs(tx - cx) + Math.abs(ty - cy) > 0.002 ? requestAnimationFrame(tick) : 0;
    }
    const aim = (x, y) => { tx = x; ty = y; if (!raf) raf = requestAnimationFrame(tick); };
    stage.addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse') return;
        const b = stage.getBoundingClientRect();
        aim(((e.clientX - b.left) / b.width) * 2 - 1, ((e.clientY - b.top) / b.height) * 2 - 1);
    });
    stage.addEventListener('pointerleave', () => aim(0, 0));
})();

// Gallery: start centred, drag to scroll
(() => {
    const s = document.querySelector('.strip');
    if (!s) return;
    let down = false, x = 0, left = 0;
    const centre = () => { s.scrollLeft = (s.scrollWidth - s.clientWidth) / 2; };
    centre();
    addEventListener('load', centre);
    s.addEventListener('pointerdown', (e) => {
        if (e.pointerType !== 'mouse') return;
        down = true; x = e.clientX; left = s.scrollLeft;
        s.classList.add('drag');
        s.setPointerCapture(e.pointerId);
    });
    s.addEventListener('pointermove', (e) => { if (down) s.scrollLeft = left - (e.clientX - x); });
    ['pointerup', 'pointercancel'].forEach((t) => s.addEventListener(t, () => { down = false; s.classList.remove('drag'); }));
})();
