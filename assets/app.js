import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

function setMenuOpen(open) {
    const menu = document.getElementById('nav-menu');
    const toggle = document.querySelector('[data-nav-toggle]');
    if (!menu || !toggle) return;

    menu.classList.toggle('active', open);
    document.body.classList.toggle('no-scroll', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Zavřít menu' : 'Otevřít menu');
}

// ---------- light / dark mode ----------
// The initial state is set by an inline script in base.html.twig (before rendering).
const darkQuery = window.matchMedia('(prefers-color-scheme: dark)');

function storedTheme() {
    try {
        return localStorage.getItem('theme');
    } catch (e) {
        return null;
    }
}

function applyTheme(theme) {
    document.documentElement.dataset.theme = theme;
    document.querySelector('meta[name="theme-color"]')?.setAttribute('content', theme === 'dark' ? '#0b0b0c' : '#ffffff');
    syncThemeToggle();
}

function syncThemeToggle() {
    const toggle = document.querySelector('[data-theme-toggle]');
    if (!toggle) return;

    const label = document.documentElement.dataset.theme === 'dark' ? 'Přepnout na světlý režim' : 'Přepnout na tmavý režim';
    toggle.setAttribute('aria-label', label);
    toggle.setAttribute('title', label);
}

function toggleTheme() {
    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    try {
        localStorage.setItem('theme', next);
    } catch (e) {
        // without storage the choice just isn't remembered
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (document.startViewTransition && !reduceMotion) {
        document.startViewTransition(() => applyTheme(next));
    } else {
        applyTheme(next);
    }
}

// if the user hasn't chosen anything, follow the system mode change
darkQuery.addEventListener('change', (event) => {
    if (!storedTheme()) applyTheme(event.matches ? 'dark' : 'light');
});

// Delegated listeners are registered once and survive Turbo navigation.
document.addEventListener('click', (event) => {
    if (event.target.closest('[data-theme-toggle]')) {
        toggleTheme();
    } else if (event.target.closest('[data-nav-toggle]')) {
        const menu = document.getElementById('nav-menu');
        setMenuOpen(!menu?.classList.contains('active'));
    } else if (event.target.closest('#nav-menu a')) {
        setMenuOpen(false);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setMenuOpen(false);
});

document.addEventListener('turbo:load', () => {
    syncThemeToggle();

    setTimeout(() => {
        // keep error messages so the user has time to read them
        document.querySelectorAll('.flash-success').forEach(flash => flash.remove());
    }, 10000); // 10 seconds
});

document.addEventListener('turbo:before-cache', () => setMenuOpen(false));
