let swiper3 = new Swiper(".mySwiper", {
    spaceBetween: 0,
    slidesPerView: 5,
});
let swiper2 = new Swiper(".mySwiper2", {
    spaceBetween: 10,
    thumbs: {
        swiper: swiper3,
    },
});