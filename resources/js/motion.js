// Site-wide scroll motion: blocks fade up as they arrive, and photos drift (parallax).
// Uses the `translate` / `scale` properties so it never fights the hover `transform`s.
// Nothing runs under reduced motion, and nothing is hidden if this script fails to load.
if (!matchMedia('(prefers-reduced-motion:reduce)').matches && 'IntersectionObserver' in window) {
    reveal();
    parallax();
}

function reveal() {
    const MAX_DEPTH = 4;

    // A card (background, border, shadow or clipping) arrives as one piece
    const boxed = (s) => s.backgroundImage !== 'none' || s.backgroundColor !== 'rgba(0, 0, 0, 0)'
        || s.boxShadow !== 'none' || parseFloat(s.borderTopWidth) > 0 || s.overflowX !== 'visible';

    // Plain wrappers are opened up so their parts can arrive one after another
    const blocks = (el, depth, out) => {
        for (const child of el.children) {
            const s = getComputedStyle(child);
            if (s.display === 'none' || s.position === 'absolute' || s.position === 'fixed'
                || child.matches('script, style, template, [aria-hidden="true"]')) continue;

            const parts = [...child.children];
            const open = depth < MAX_DEPTH && parts.length && !boxed(s)
                && (child.classList.contains('wrap') || child.offsetHeight > innerHeight * 0.45)
                && ![...child.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim())
                && parts.every((p) => getComputedStyle(p).display !== 'inline');

            if (open || s.display === 'contents') blocks(child, depth + 1, out);
            else if (s.display !== 'inline') out.push(child);
        }
        return out;
    };

    const io = new IntersectionObserver((entries) => {
        entries.filter((en) => en.isIntersecting).forEach(({ target }, i) => {
            io.unobserve(target);
            target.removeAttribute('data-reveal');
            target.animate(
                [{ opacity: 0, translate: '0 32px' }, { opacity: 1, translate: '0 0' }],
                { duration: 700, delay: Math.min(i, 6) * 90, easing: 'cubic-bezier(.2,.7,.2,1)', fill: 'backwards' },
            );
        });
        // the huge top margin counts anything already scrolled past, so a fast jump strands nothing
    }, { rootMargin: '100000px 0px 0px 0px' });

    const roots = document.querySelectorAll('main section, .footer');
    roots.forEach((root) => {
        if (root.parentElement.closest('main section')) return; // handled by its outer section
        blocks(root, 0, []).forEach((el) => {
            // Only hide what is still below the fold, so nothing visible blinks
            if (el.getBoundingClientRect().top < innerHeight) return;
            el.setAttribute('data-reveal', '');
            io.observe(el);
        });
    });
}

function parallax() {
    // Photos that fill a clipping frame, on any page: they slide inside it as the frame goes by.
    // Found by shape, so new pages and photos need nothing added here.
    const framed = [...document.querySelectorAll('main img, main video')].filter((el) => {
        const frame = el.parentElement;
        return el.offsetWidth >= 180 && el.offsetHeight >= 140
            && getComputedStyle(el).objectFit === 'cover'
            && getComputedStyle(frame).overflowY !== 'visible'
            && Math.abs(frame.clientHeight - el.offsetHeight) < 24;
    });
    // Loose layers that drift at their own pace, for depth: [selector, travel in px]
    const floats = [
        ['.h-side', 50], ['.h-blob', 120], ['.h-card-img', 40], ['.h-3d', 24], ['.h-member-cards', 50],
        ['.ab-mosaic figure:nth-child(odd)', 36], ['.ab-photo-row img:nth-child(even)', 32],
        ['.mp-visual', 60], ['.programmes .photos .inset', 48], ['.bs .live-box', 40],
    ].flatMap(([sel, travel]) => [...document.querySelectorAll(sel)].map((el) => ({ el, travel, y: 0 })));
    // Hero backdrops trail behind the page, bottom edge stays put; hero words lag a little too
    const heroes = [...document.querySelectorAll('.h-hero-photo, .b-hero')];
    const words = [...document.querySelectorAll('.h-copy')];

    let queued = false;
    const draw = () => {
        queued = false;
        const vh = innerHeight;
        const reach = innerWidth < 1025 ? 0.5 : 1; // stacked layouts have less room to drift
        // -1 … 1 as a box travels from the bottom of the screen to the top
        const at = (top, h) => Math.min(Math.max((vh / 2 - top - h / 2) / (vh / 2 + h / 2), -1), 1);

        // read everything first, then write, so the browser lays out only once
        const photos = framed.map((el) => [el, el.parentElement.getBoundingClientRect()]);
        const layers = floats.map((f) => [f, f.el.getBoundingClientRect()]);

        photos.forEach(([el, r]) => {
            if (r.bottom < 0 || r.top > vh || !r.height) return;
            const max = Math.min(64, r.height * 0.11);
            el.style.translate = `0 ${(at(r.top, r.height) * max).toFixed(1)}px`;
            el.style.scale = (1 + (2 * max) / r.height).toFixed(4);
        });
        layers.forEach(([f, r]) => {
            if (r.bottom < -150 || r.top > vh + 150 || !r.height) return;
            f.y = -at(r.top - f.y, r.height) * f.travel * reach;
            f.el.style.translate = `0 ${f.y.toFixed(1)}px`;
        });
        heroes.forEach((el) => {
            const y = Math.min(Math.max(scrollY * 0.4, 0), el.offsetHeight).toFixed(1);
            if (el.classList.contains('b-hero')) {
                el.style.setProperty('--py', `${y}px`); // its texture is a pseudo-element
            } else {
                el.style.translate = `0 ${y}px`;
                el.style.clipPath = `inset(0 0 ${y}px 0)`;
            }
        });
        words.forEach((el) => {
            el.style.translate = reach === 1 ? `0 ${Math.min(scrollY * 0.18, 160).toFixed(1)}px` : '';
        });
    };
    const queue = () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(draw);
    };
    addEventListener('scroll', queue, { passive: true });
    addEventListener('resize', queue);
    draw();
}
