(() => {
    const initCarousel = (carousel) => {
        const track = carousel.querySelector('.portal-carousel-track');
        const slides = Array.from(carousel.querySelectorAll('.portal-carousel-slide'));
        const prevButton = carousel.querySelector('.portal-carousel-prev');
        const nextButton = carousel.querySelector('.portal-carousel-next');

        if (!track || slides.length === 0) return;

        let index = 0;
        const maxIndex = slides.length - 1;

        const setIndex = (nextIndex) => {
            if (nextIndex < 0) nextIndex = maxIndex;
            if (nextIndex > maxIndex) nextIndex = 0;
            index = nextIndex;
            track.style.transform = `translateX(-${index * 100}%)`;
        };

        const autoplayEnabled = String(carousel.getAttribute('data-autoplay') || '').toLowerCase() === 'true';
        const intervalMs = Math.max(1500, parseInt(carousel.getAttribute('data-interval') || '4000', 10) || 4000);
        let timer = null;

        const stop = () => {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        const start = () => {
            if (!autoplayEnabled || slides.length <= 1 || timer) return;
            timer = window.setInterval(() => setIndex(index + 1), intervalMs);
        };

        if (prevButton) {
            prevButton.addEventListener('click', () => setIndex(index - 1));
        }
        if (nextButton) {
            nextButton.addEventListener('click', () => setIndex(index + 1));
        }

        carousel.addEventListener('mouseenter', stop);
        carousel.addEventListener('mouseleave', start);
        carousel.addEventListener('focusin', stop);
        carousel.addEventListener('focusout', start);

        setIndex(0);
        start();
    };

    const boot = () => {
        document.querySelectorAll('.portal-carousel').forEach(initCarousel);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();

