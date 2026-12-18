import './bootstrap';

const slider = document.querySelector('[data-hero-slider]');

if (slider) {
    const slides = [...slider.querySelectorAll('.hero-slide')];
    const dots = [...slider.querySelectorAll('[data-slide-to]')];
    const counter = document.querySelector('[data-slide-count]');
    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeIndex = 0;
    let timer;

    const showSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            const active = slideIndex === activeIndex;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
            slide.toggleAttribute('inert', !active);
            slide.setAttribute('aria-label', `${slideIndex + 1} dari ${slides.length}`);
        });

        dots.forEach((dot, dotIndex) => {
            const active = dotIndex === activeIndex;
            dot.classList.toggle('is-active', active);
            if (active) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });

        if (counter) counter.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
    };

    const stopAutoplay = () => window.clearInterval(timer);
    const startAutoplay = () => {
        stopAutoplay();
        if (slides.length > 1 && !motionPreference.matches && !document.hidden) {
            timer = window.setInterval(() => showSlide(activeIndex + 1), 5000);
        }
    };

    slider.querySelector('[data-slide-prev]')?.addEventListener('click', () => {
        showSlide(activeIndex - 1);
        startAutoplay();
    });
    slider.querySelector('[data-slide-next]')?.addEventListener('click', () => {
        showSlide(activeIndex + 1);
        startAutoplay();
    });
    dots.forEach((dot) => dot.addEventListener('click', () => {
        showSlide(Number(dot.dataset.slideTo));
        startAutoplay();
    }));

    slider.addEventListener('mouseenter', stopAutoplay);
    slider.addEventListener('mouseleave', startAutoplay);
    slider.addEventListener('focusin', stopAutoplay);
    slider.addEventListener('focusout', (event) => {
        if (!slider.contains(event.relatedTarget)) startAutoplay();
    });
    document.addEventListener('visibilitychange', startAutoplay);
    motionPreference.addEventListener('change', startAutoplay);
    startAutoplay();
}
