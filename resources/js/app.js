// Shared on every page: scroll motion, sticky header, mobile menu, and links without a destination yet.
import './motion';

const header = document.querySelector('.header');
const burger = header?.querySelector('.burger');

// The header stays at the top and turns white (`scrolled`) once the page has moved under it.
// Where it opens on a dark hero it waits until that whole section has gone by, wearing a navy
// shade (`shaded`) meanwhile so the white links stay readable.
if (header) {
    const hero = header.classList.contains('header-dark') ? document.querySelector('main section') : null;
    const stick = () => {
        const moved = scrollY > 8;
        const past = hero ? hero.getBoundingClientRect().bottom <= header.offsetHeight : moved;
        header.classList.toggle('scrolled', past);
        header.classList.toggle('shaded', Boolean(hero) && moved && !past);
    };
    addEventListener('scroll', stick, { passive: true });
    stick();
}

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
