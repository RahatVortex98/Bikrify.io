const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Mobile navigation
const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.getElementById('mobile-menu');
if (toggle && menu) {
    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        menu.hidden = !open;
    };
    toggle.addEventListener('click', () => setOpen(menu.hidden));
    menu.addEventListener('click', (event) => event.target.closest('a') && setOpen(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) {
            setOpen(false);
            toggle.focus();
        }
    });
}

// Reveal on scroll. Elements already in view are left alone so first paint is never delayed.
if (!reducedMotion && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach((entry, index) => {
            entry.target.style.setProperty('--delay', `${Math.min(index, 4) * 70}ms`);
            entry.target.classList.add('reveal-in');
            entry.target.classList.remove('reveal-ready');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px' });

    document.querySelectorAll('[data-reveal]').forEach((element) => {
        if (element.getBoundingClientRect().top > window.innerHeight) {
            element.classList.add('reveal-ready');
            observer.observe(element);
        }
    });
}

// Copy link
document.querySelectorAll('[data-copy-link]').forEach((button) => {
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copyLink);
            button.textContent = 'Link copied';
        } catch {
            button.textContent = 'Copy failed';
        }
    });
});

// Block double submission of public forms
document.querySelectorAll('form[data-once]').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = 'Sending…';
    });
});
window.addEventListener('pageshow', (event) => event.persisted && window.location.reload());

document.querySelectorAll('[data-blog-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');

    if (!(track instanceof HTMLElement)) {
        return;
    }

    carousel.querySelectorAll('[data-carousel-prev], [data-carousel-next]').forEach((button) => {
        button.addEventListener('click', () => {
            const direction = button.hasAttribute('data-carousel-next') ? 1 : -1;

            track.scrollBy({
                left: direction * Math.min(track.clientWidth * 0.85, 640),
                behavior: reducedMotion ? 'auto' : 'smooth',
            });
        });
    });
});

// "On this page": mark the section currently being read.
const tocLinks = [...document.querySelectorAll('[data-toc] a[href^="#"]')];
const tocSections = tocLinks.map((link) => document.getElementById(decodeURIComponent(link.hash.slice(1))));
if (tocLinks.length && tocSections.every(Boolean)) {
    const mark = () => {
        // The last section whose top has passed just under the sticky header.
        let current = 0;
        tocSections.forEach((section, index) => {
            if (section.getBoundingClientRect().top <= 140) current = index;
        });
        tocLinks.forEach((link, index) => {
            if (index === current) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    };
    window.addEventListener('scroll', mark, { passive: true });
    window.addEventListener('resize', mark);
    mark();
}

// Header dropdown: opens on click, closes on Escape, outside click or when focus leaves it.
document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
    const button = dropdown.querySelector('[data-dropdown-toggle]');
    const panel = dropdown.querySelector('[data-dropdown-panel]');
    const setOpen = (open) => {
        button.setAttribute('aria-expanded', String(open));
        panel.hidden = !open;
    };
    button.addEventListener('click', () => setOpen(panel.hidden));
    document.addEventListener('click', (event) => !dropdown.contains(event.target) && setOpen(false));
    dropdown.addEventListener('focusout', (event) => event.relatedTarget && !dropdown.contains(event.relatedTarget) && setOpen(false));
    dropdown.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) {
            setOpen(false);
            button.focus();
        }
    });
});
