(() => {
    'use strict';

    document.documentElement.classList.add('js');

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const header = document.querySelector('[data-sticky-header]');
    const backToTop = document.querySelector('[data-back-to-top]');

    const updateChrome = () => {
        const scrolled = window.scrollY > 18;
        header?.classList.toggle('is-scrolled', scrolled);
        backToTop?.classList.toggle('is-visible', window.scrollY > 420);
    };

    updateChrome();
    window.addEventListener('scroll', updateChrome, { passive: true });

    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
    });

    const revealTargets = [
        '.page-heading',
        '.metric-card',
        '.feature-card',
        '.institution-card',
        '.card',
        '.table-responsive',
        '.empty-state',
        '.process-step',
        '.section-heading',
        '.hero-copy',
        '.hero-identity-card'
    ];

    document.querySelectorAll(revealTargets.join(',')).forEach((element, index) => {
        if (!element.classList.contains('reveal') && !element.classList.contains('reveal-left') && !element.classList.contains('reveal-right')) {
            element.classList.add('reveal-up');
        }
        element.style.transitionDelay = `${Math.min(index % 5, 4) * 65}ms`;
    });

    if (!reducedMotion && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                currentObserver.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -36px 0px' });

        document.querySelectorAll('.reveal,.reveal-up,.reveal-left,.reveal-right').forEach((element) => observer.observe(element));
    } else {
        document.querySelectorAll('.reveal,.reveal-up,.reveal-left,.reveal-right').forEach((element) => element.classList.add('is-revealed'));
    }

    const counters = document.querySelectorAll('.js-counter[data-count]');
    const animateCounter = (element) => {
        const target = Number(element.dataset.count || 0);
        if (!Number.isFinite(target) || reducedMotion) {
            element.textContent = String(target);
            return;
        }

        const duration = 900;
        const startedAt = performance.now();
        const tick = (now) => {
            const progress = Math.min((now - startedAt) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            element.textContent = String(Math.round(target * eased));
            if (progress < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    if ('IntersectionObserver' in window && !reducedMotion) {
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.6 });
        counters.forEach((counter) => counterObserver.observe(counter));
    } else {
        counters.forEach(animateCounter);
    }

    const parallaxElements = [...document.querySelectorAll('[data-parallax-speed]')];
    if (!reducedMotion && parallaxElements.length > 0) {
        let ticking = false;
        const renderParallax = () => {
            const offset = window.scrollY;
            parallaxElements.forEach((element) => {
                const speed = Number(element.dataset.parallaxSpeed || 0);
                const shift = Math.max(-42, Math.min(42, offset * speed));
                element.style.setProperty('--parallax-y', `${shift}px`);
                element.style.translate = `0 var(--parallax-y)`;
            });
            ticking = false;
        };
        window.addEventListener('scroll', () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(renderParallax);
        }, { passive: true });
        renderParallax();
    }

    document.querySelectorAll('a[href^="#"], a[href*="#"]').forEach((link) => {
        link.addEventListener('click', () => {
            const openCanvas = document.querySelector('.offcanvas.show');
            if (!openCanvas || typeof bootstrap === 'undefined') return;
            bootstrap.Offcanvas.getInstance(openCanvas)?.hide();
        });
    });
})();
