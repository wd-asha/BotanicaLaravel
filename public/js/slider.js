/* Слайдер на главной */
document.addEventListener('DOMContentLoaded', () => {

    const slides = document.querySelectorAll('.slide');
    const pags = document.querySelectorAll('.pag');
    const slider = document.querySelector('.frontpage__slider');

    let currentIndex = 0;
    let timer = null;
    /* время показа одного слайда */
    const delay = 6000;

    function resetSlides() {
        slides.forEach(slide => {
            slide.classList.remove('slide-active');

            slide.querySelector('.slide__title')?.classList.remove('slide__title_shift');
            slide.querySelector('.slide__aboveTitle')?.classList.remove('slide__aboveTitle_shift');
            slide.querySelector('.slide__text')?.classList.remove('slide__text_shift');
            slide.querySelector('.slide__link')?.classList.remove('slide__link_shift');
        });

        pags.forEach(p => p.classList.remove('pag-active'));
    }

    function animateSlide(slide) {
        const title = slide.querySelector('.slide__title');
        const above = slide.querySelector('.slide__aboveTitle');
        const text  = slide.querySelector('.slide__text');
        const link  = slide.querySelector('.slide__link');

        // Принудительный reflow для перезапуска CSS-анимации
        void slide.offsetWidth;

        above?.classList.add('slide__aboveTitle_shift');
        title?.classList.add('slide__title_shift');
        text?.classList.add('slide__text_shift');
        link?.classList.add('slide__link_shift');
    }

    function showSlide(index) {
        resetSlides();

        slides[index].classList.add('slide-active');
        pags[index].classList.add('pag-active');

        animateSlide(slides[index]);
        currentIndex = index;
    }

    function nextSlide() {
        let next = currentIndex + 1;
        if (next >= slides.length) next = 0;
        showSlide(next);
    }

    function startAuto() {
        if (!timer) {
            timer = setInterval(nextSlide, delay);
        }
    }

    function stopAuto() {
        clearInterval(timer);
        timer = null;
    }

    // Пагинация
    pags.forEach((pag, index) => {
        pag.addEventListener('click', () => {
            showSlide(index);
        });
    });

    // Hover pause
    slider.addEventListener('mouseenter', stopAuto);
    slider.addEventListener('mouseleave', startAuto);

    // Инициализация
    showSlide(0);
    startAuto();
});
