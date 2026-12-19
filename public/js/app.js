/* AURA — storefront interactions.
   Progressive enhancement only: every page works with this file missing. */
(function () {
    'use strict';

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- header ---------- */
    const header = document.querySelector('[data-header]');
    if (header) {
        const onScroll = () => header.classList.toggle('is-stuck', window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* ---------- mobile navigation ---------- */
    const navToggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-nav]');
    if (navToggle && nav) {
        navToggle.addEventListener('click', () => {
            const open = nav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(open));
            document.body.style.overflow = open ? 'hidden' : '';
        });
        nav.addEventListener('click', (event) => {
            if (event.target === nav) {
                nav.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        });
    }

    /* ---------- account menu ---------- */
    document.querySelectorAll('[data-account-menu]').forEach((menu) => {
        const toggle = menu.querySelector('[data-account-toggle]');
        if (!toggle) return;
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const open = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
        document.addEventListener('click', () => {
            menu.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });

    /* ---------- flash dismiss ---------- */
    document.querySelectorAll('.flash__close').forEach((btn) => {
        btn.addEventListener('click', () => btn.closest('.flash')?.remove());
    });

    /* ---------- toasts ---------- */
    const toastStack = document.createElement('div');
    toastStack.className = 'toast-stack';
    toastStack.setAttribute('aria-live', 'polite');
    document.body.appendChild(toastStack);

    function toast(message) {
        const el = document.createElement('div');
        el.className = 'toast';
        el.textContent = message;
        toastStack.appendChild(el);
        setTimeout(() => el.remove(), 3800);
    }

    /* ---------- wishlist toggle (AJAX, falls back to a normal post) ---------- */
    document.querySelectorAll('[data-wish-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button');
            const token = form.querySelector('input[name="_token"]')?.value;
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json',
                    },
                    credentials: 'same-origin',
                });
                if (response.status === 401 || response.redirected) {
                    window.location.href = '/login';
                    return;
                }
                const data = await response.json();
                button.classList.toggle('is-on', data.added);
                button.setAttribute('aria-pressed', String(data.added));
                const svg = button.querySelector('svg');
                if (svg) svg.setAttribute('fill', data.added ? 'currentColor' : 'none');
                const label = button.querySelector('[data-wish-label]');
                if (label) {
                    label.textContent = data.added
                        ? (form.dataset.labelSaved || label.textContent)
                        : (form.dataset.labelSave || label.textContent);
                }
                const counter = document.querySelector('[data-wishlist-count]');
                if (counter) {
                    counter.textContent = data.count;
                    counter.hidden = data.count === 0;
                }
                toast(data.message);
            } catch (error) {
                form.submit();
            }
        });
    });

    /* ---------- product gallery ---------- */
    const galleryMain = document.querySelector('[data-gallery-main]');
    document.querySelectorAll('[data-gallery-thumb]').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            if (!galleryMain) return;
            galleryMain.src = thumb.dataset.src;
            document.querySelectorAll('[data-gallery-thumb]').forEach((t) => t.classList.remove('is-current'));
            thumb.classList.add('is-current');
        });
    });

    /* ---------- quantity steppers ---------- */
    document.querySelectorAll('[data-qty]').forEach((wrap) => {
        const input = wrap.querySelector('input');
        if (!input) return;
        const max = parseInt(input.max || '99', 10);
        wrap.querySelectorAll('button').forEach((btn) => {
            btn.addEventListener('click', () => {
                const step = btn.dataset.step === 'up' ? 1 : -1;
                const next = Math.min(max, Math.max(1, (parseInt(input.value, 10) || 1) + step));
                input.value = next;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    });

    /* ---------- filter forms submit on change ---------- */
    document.querySelectorAll('[data-autosubmit] select, [data-autosubmit] input[type="radio"]').forEach((field) => {
        field.addEventListener('change', () => field.closest('form')?.submit());
    });

    /* ---------- scroll reveal ---------- */
    const revealables = document.querySelectorAll('[data-reveal]');
    /* staggered sequence: elements sharing a parent step in one after another */
    const seen = new Map();
    revealables.forEach((el) => {
        const parent = el.parentElement;
        const i = seen.get(parent) || 0;
        seen.set(parent, i + 1);
        if (i > 0) el.style.setProperty('--d', Math.min(i, 9) * 70 + 'ms');
    });
    if (revealables.length) {
        if (reduceMotion || !('IntersectionObserver' in window)) {
            revealables.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
            revealables.forEach((el) => observer.observe(el));
        }
    }

    /* ---------- hero parallax (pointer, pointer-fine only) ---------- */
    const heroFrame = document.querySelector('[data-hero-frame]');
    if (heroFrame && !reduceMotion && window.matchMedia('(pointer: fine)').matches) {
        const hero = heroFrame.closest('.hero');
        hero?.addEventListener('pointermove', (event) => {
            const rect = hero.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;
            heroFrame.style.transform = `perspective(1200px) rotateY(${x * 8}deg) rotateX(${-y * 6}deg) translateZ(0)`;
        });
        hero?.addEventListener('pointerleave', () => {
            heroFrame.style.transform = '';
        });
    }

    /* ---------- smooth scrolling (Lenis, if it loaded) ---------- */
    if (!reduceMotion && window.Lenis) {
        const lenis = new window.Lenis({ duration: 1.05, smoothWheel: true });
        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);
    }
})();

  /* mobile filters */
  document.querySelectorAll('[data-filters]').forEach(function (box) {
    var btn = box.querySelector('[data-filters-toggle]');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var open = box.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    if (window.matchMedia('(min-width: 901px)').matches) btn.setAttribute('aria-expanded', 'true');
  });
