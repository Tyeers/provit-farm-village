(() => {
    const carousel = document.querySelector('[data-promo-carousel]');

    if (!carousel) {
        return;
    }

    const track = carousel.querySelector('[data-promo-track]');
    const slides = Array.from(track.querySelectorAll('.promo-slide'));
    const dots = Array.from(carousel.querySelectorAll('[data-promo-index]'));
    const previousButton = carousel.querySelector('[data-promo-previous]');
    const nextButton = carousel.querySelector('[data-promo-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const autoplayDelay = 5500;
    let activeSlide = 0;
    let autoplayTimer;
    let isHovered = false;

    function scheduleAutoplay() {
        window.clearTimeout(autoplayTimer);

        if (reducedMotion.matches || isHovered || document.hidden || carousel.contains(document.activeElement)) {
            return;
        }

        autoplayTimer = window.setTimeout(() => {
            showSlide(activeSlide + 1);
        }, autoplayDelay);
    }

    function showSlide(index) {
        activeSlide = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${activeSlide * 100}%)`;

        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === activeSlide;
            slide.setAttribute('aria-hidden', String(!isActive));
            slide.tabIndex = isActive ? 0 : -1;
        });

        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === activeSlide;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-pressed', String(isActive));
        });

        scheduleAutoplay();
    }

    previousButton.addEventListener('click', () => showSlide(activeSlide - 1));
    nextButton.addEventListener('click', () => showSlide(activeSlide + 1));
    dots.forEach((dot) => {
        dot.addEventListener('click', () => showSlide(Number(dot.dataset.promoIndex)));
    });

    carousel.addEventListener('mouseenter', () => {
        isHovered = true;
        window.clearTimeout(autoplayTimer);
    });
    carousel.addEventListener('mouseleave', () => {
        isHovered = false;
        scheduleAutoplay();
    });
    carousel.addEventListener('focusin', () => window.clearTimeout(autoplayTimer));
    carousel.addEventListener('focusout', (event) => {
        if (!carousel.contains(event.relatedTarget)) {
            scheduleAutoplay();
        }
    });
    document.addEventListener('visibilitychange', scheduleAutoplay);
    reducedMotion.addEventListener?.('change', scheduleAutoplay);

    scheduleAutoplay();
})();
