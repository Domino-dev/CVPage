const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

// With Turbo enabled both events fire – init must be idempotent.
document.addEventListener('DOMContentLoaded', initPage);
document.addEventListener('turbo:load', initPage);

// Global listeners are registered only once (the script in <head> doesn't rerun on Turbo navigation).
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
                observer.unobserve(entry.target); // saves performance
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
