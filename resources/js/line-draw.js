// Line icons draw themselves, stroke after stroke, the same way the homepage's do:
// once when they scroll into view, then again on hover or keyboard focus of their card.
// Each img[data-draw] is swapped for its inline SVG so its paths can be animated.
// Optional: data-draw-spread="1.6" (seconds the stagger is spread over, default 0.9).
// The card is the nearest [data-draw-card], else the icon's parent.
const calm = matchMedia('(prefers-reduced-motion:reduce)').matches;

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
    const spread = parseFloat(img.dataset.drawSpread) || 0.9;
    const paths = svg.querySelectorAll('path, circle, ellipse, line, polyline, polygon, rect');
    paths.forEach((p, i) => {
        p.setAttribute('pathLength', '1');
        p.classList.add('ln');
        p.style.setProperty('--d', `${(i * spread) / paths.length}s`);
    });
    if (!calm) svg.classList.add('wait');
    img.replaceWith(svg);
    if (calm) return;

    const build = () => {
        svg.classList.remove('wait', 'build');
        void svg.getBoundingClientRect();
        svg.classList.add('build');
    };
    const card = svg.closest('[data-draw-card]') || svg.parentElement;
    card.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') build(); });
    card.addEventListener('focusin', (e) => { if (e.target.matches(':focus-visible')) build(); });
    const io = new IntersectionObserver((en) => {
        if (en[0].isIntersecting) { build(); io.disconnect(); }
    }, { threshold: 0.6 });
    io.observe(svg);
});
