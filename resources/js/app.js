document.documentElement.classList.add('js');

/* Scroll reveal ---------------------------------------------------------- */
function initReveal(root = document) {
    const items = [...root.querySelectorAll('.reveal:not(.is-visible)')];
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -6% 0px', threshold: 0.01 });

    items.forEach((el) => observer.observe(el));

    setTimeout(() => {
        if (items.every((el) => !el.classList.contains('is-visible'))) {
            items.forEach((el) => el.classList.add('is-visible'));
        }
    }, 1600);
}

/* Sticky header ---------------------------------------------------------- */
function initHeader() {
    const header = document.querySelector('[data-header]');
    if (!header) return;

    const update = () => header.classList.toggle('is-stuck', window.scrollY > 40);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/* Theme ------------------------------------------------------------------ */
function initTheme() {
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const root = document.documentElement;
            const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
            root.dataset.theme = next;
            try { localStorage.setItem('manara-theme', next); } catch (e) {}
            document.querySelectorAll('[data-theme-icon]').forEach((icon) => {
                icon.style.display = icon.dataset.themeIcon === next ? 'none' : 'block';
            });
        });
    });
}

/* Mobile menu ------------------------------------------------------------ */
function initMenu() {
    const menu = document.querySelector('[data-mobile-menu]');
    const open = document.querySelector('[data-menu-open]');
    const close = document.querySelector('[data-menu-close]');
    if (!menu) return;

    open?.addEventListener('click', () => menu.classList.add('is-open'));
    close?.addEventListener('click', () => menu.classList.remove('is-open'));
    menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => menu.classList.remove('is-open')));
}

/* Lightbox --------------------------------------------------------------- */
function initLightbox() {
    const triggers = [...document.querySelectorAll('[data-lightbox]')];
    if (!triggers.length) return;

    const box = document.createElement('div');
    box.className = 'lightbox';
    box.innerHTML = `
        <button class="lb-close" aria-label="close">✕</button>
        <button class="lb-prev" aria-label="previous">‹</button>
        <img alt="">
        <button class="lb-next" aria-label="next">›</button>`;
    document.body.appendChild(box);

    const img = box.querySelector('img');
    let index = 0;

    const show = (i) => {
        index = (i + triggers.length) % triggers.length;
        img.src = triggers[index].dataset.lightbox;
        box.classList.add('is-open');
    };

    triggers.forEach((el, i) => el.addEventListener('click', () => show(i)));
    box.querySelector('.lb-close').addEventListener('click', () => box.classList.remove('is-open'));
    box.querySelector('.lb-prev').addEventListener('click', () => show(index - 1));
    box.querySelector('.lb-next').addEventListener('click', () => show(index + 1));
    box.addEventListener('click', (e) => { if (e.target === box) box.classList.remove('is-open'); });
    document.addEventListener('keydown', (e) => {
        if (!box.classList.contains('is-open')) return;
        if (e.key === 'Escape') box.classList.remove('is-open');
        if (e.key === 'ArrowRight') show(index + 1);
        if (e.key === 'ArrowLeft') show(index - 1);
    });
}

/* Copy to clipboard ------------------------------------------------------ */
function initCopy() {
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.copy);
                const original = btn.dataset.label || btn.textContent;
                btn.dataset.label = original;
                btn.textContent = btn.dataset.copiedLabel || '✓';
                setTimeout(() => { btn.textContent = original; }, 1800);
            } catch (e) {}
        });
    });
}

/* Date inputs: sensible minimums ---------------------------------------- */
function initDates() {
    const today = new Date().toISOString().slice(0, 10);
    document.querySelectorAll('input[type="date"]').forEach((input) => {
        if (!input.min) input.min = today;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initReveal();
    initHeader();
    initTheme();
    initMenu();
    initLightbox();
    initCopy();
    initDates();
});

document.addEventListener('livewire:navigated', () => initReveal());
