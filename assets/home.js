const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

// Při zapnutém Turbo se spustí obě události – init musí být idempotentní.
document.addEventListener('DOMContentLoaded', initPage);
document.addEventListener('turbo:load', initPage);

// Globální listenery registrujeme jen jednou (skript v <head> se při Turbo navigaci znovu nespouští).
let ticking = false;
window.addEventListener('scroll', () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => {
        updateScrollEffects();
        ticking = false;
    });
}, { passive: true });

function initPage() {
    initializeObservers();
    addAnimation();
    updateScrollEffects();
}

function updateScrollEffects() {
    const scrollPosition = window.scrollY;

    document.querySelector('.site-header')?.classList.toggle('scrolled', scrollPosition > 10);

    if (prefersReducedMotion.matches) return;
    const img = document.querySelector('#photo-splitter img');
    if (img) img.style.transform = `scale(${1 + scrollPosition / 5000})`;
}

// about me animation
function initializeObservers() {
    const elements = document.querySelectorAll('.scroll-reveal:not(.visible)');
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target); // šetří výkon
            }
        });
    }, { threshold: 0.1 });

    elements.forEach(el => observer.observe(el));
}

function addAnimation() {
    if (prefersReducedMotion.matches) return;

    document.querySelectorAll('.scroller').forEach(scroller => {
        if (scroller.dataset.animated === 'true') return;

        scroller.setAttribute('data-animated', true);
        const scrollerInner = scroller.querySelector('.scroller__inner');
        Array.from(scrollerInner.children).forEach(item => {
            const duplicatedItem = item.cloneNode(true);
            duplicatedItem.setAttribute('aria-hidden', true);
            scrollerInner.appendChild(duplicatedItem);
        });
    });
}
