// Programmes page: line icons draw themselves once when scrolled into view,
// and again on hover or keyboard focus. Nothing runs under reduced motion,
// so the icons simply stay drawn.
if (!matchMedia('(prefers-reduced-motion:reduce)').matches) {
    const build = (el) => {
        el.classList.remove('armed', 'build');
        void el.offsetWidth; // restart the animations
        el.classList.add('build');
    };

    document.querySelectorAll('[data-draw]').forEach((el) => {
        el.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') build(el); });
        el.addEventListener('focusin', (e) => { if (e.target.matches(':focus-visible')) build(el); });
    });

    // Hide icons that are still below the fold, then draw them as they arrive
    const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
            if (!en.isIntersecting) return;
            io.unobserve(en.target);
            build(en.target);
        });
    }, { threshold: 0.5 });
    document.querySelectorAll('[data-draw]').forEach((el) => {
        const r = el.getBoundingClientRect();
        if (r.top > innerHeight) el.classList.add('armed');
        io.observe(el);
    });
}
