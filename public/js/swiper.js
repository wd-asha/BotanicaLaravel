sPerView = 6;
spaceBetween = 36;

let swiper3 = new Swiper(".mySwiper", {
    slidesPerView: sPerView,
    spaceBetween: spaceBetween,
    freeMode: true,
    grabCursor: true,
    initialSlide: 0,
    loop: true,
    speed: 600,
    pagination: {
        el: ".swiper-pagination",
        type: "progressbar",
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },

});

let swiper5 = new Swiper(".mySwiper5", {
    slidesPerView: sPerView,
    spaceBetween: spaceBetween,
    freeMode: true,
    grabCursor: true,
    initialSlide: 0,
    loop: false,
    speed: 600,
    pagination: {
        el: ".swiper-pagination",
        type: "progressbar",
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },

});