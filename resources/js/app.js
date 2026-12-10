// Shared on every page: mobile menu, and links without a destination yet.
const header = document.querySelector('.header');
const burger = header?.querySelector('.burger');

if (header && burger) {
    const menu = (open) => {
        header.classList.toggle('open', open);
        burger.setAttribute('aria-expanded', open);
    };
    burger.addEventListener('click', () => menu(!header.classList.contains('open')));
    document.getElementById('nav')?.addEventListener('click', (e) => {
        if (e.target.closest('a')) menu(false);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && header.classList.contains('open')) {
            menu(false);
            burger.focus();
        }
    });
}

// Links without a destination yet should not jump to the top
document.addEventListener('click', (e) => {
    if (e.target.closest('a[href="#"]')) e.preventDefault();
});
