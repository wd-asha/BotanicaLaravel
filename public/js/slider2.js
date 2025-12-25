let slide1 = document.querySelector('#slide1');
let slideTitle1 = document.querySelector('#slideTitle1');
let slideAboveTitle1 = document.querySelector('#slideAboveTitle1');
let slideLink1 = document.querySelector('#slideLink1');
let slideText1 = document.querySelector('#slideText1');
let slide2 = document.querySelector('#slide2');
let slideTitle2 = document.querySelector('#slideTitle2');
let slideAboveTitle2 = document.querySelector('#slideAboveTitle2');
let slideLink2 = document.querySelector('#slideLink2');
let slideText2 = document.querySelector('#slideText2');
let slide3 = document.querySelector('#slide3');
let slideTitle3 = document.querySelector('#slideTitle3');
let slideAboveTitle3 = document.querySelector('#slideAboveTitle3');
let slideLink3 = document.querySelector('#slideLink3');
let slideText3 = document.querySelector('#slideText3');
let slides = document.querySelectorAll('.slide');
let pag1 = document.querySelector('#pag1');
let pag2 = document.querySelector('#pag2');
let pag3 = document.querySelector('#pag3');
let pags = document.querySelectorAll('.pag');

slideTitle1.classList.add('slide__title_shift');
slideAboveTitle1.classList.add('slide__aboveTitle_shift');
slideLink1.classList.add('slide__link_shift');
slideText1.classList.add('slide__text_shift');

function resetPags() {
    pags.forEach(item => {
        item.classList.remove('pag-active');
    })
}
function resetSlades() {
    slides.forEach(item => {
        item.classList.remove('slide-active');
    })
}

pags.forEach(item => {
    item.addEventListener('click', function () {
        resetPags();
        item.classList.add('pag-active');

        if(this.id === 'pag1') {
            resetSlades();
            slide1.classList.add('slide-active');

            slideTitle1.classList.add('slide__title_shift');
            slideAboveTitle1.classList.add('slide__aboveTitle_shift');
            slideLink1.classList.add('slide__link_shift');
            slideText1.classList.add('slide__text_shift');
            slideTitle2.classList.remove('slide__title_shift');
            slideAboveTitle2.classList.remove('slide__aboveTitle_shift');
            slideLink2.classList.remove('slide__link_shift');
            slideText2.classList.remove('slide__text_shift');
            slideTitle3.classList.remove('slide__title_shift');
            slideAboveTitle3.classList.remove('slide__aboveTitle_shift');
            slideLink3.classList.remove('slide__link_shift');
            slideText3.classList.remove('slide__text_shift');
        }
        if(this.id === 'pag2') {
            resetSlades();
            slide2.classList.add('slide-active');
            slideTitle2.classList.add('slide__title_shift');
            slideAboveTitle2.classList.add('slide__aboveTitle_shift');
            slideLink2.classList.add('slide__link_shift');
            slideText2.classList.add('slide__text_shift');
            slideTitle1.classList.remove('slide__title_shift');
            slideAboveTitle1.classList.remove('slide__aboveTitle_shift');
            slideLink1.classList.remove('slide__link_shift');
            slideText1.classList.remove('slide__text_shift');
            slideTitle3.classList.remove('slide__title_shift');
            slideAboveTitle3.classList.remove('slide__aboveTitle_shift');
            slideLink3.classList.remove('slide__link_shift');
            slideText3.classList.remove('slide__text_shift');
        }
        if(this.id === 'pag3') {
            resetSlades();
            slide3.classList.add('slide-active');
            slideTitle3.classList.add('slide__title_shift');
            slideAboveTitle3.classList.add('slide__aboveTitle_shift');
            slideLink3.classList.add('slide__link_shift');
            slideText3.classList.add('slide__text_shift');
            slideTitle1.classList.remove('slide__title_shift');
            slideAboveTitle1.classList.remove('slide__aboveTitle_shift');
            slideLink1.classList.remove('slide__link_shift');
            slideText1.classList.remove('slide__text_shift');
            slideTitle2.classList.remove('slide__title_shift');
            slideAboveTitle2.classList.remove('slide__aboveTitle_shift');
            slideLink2.classList.remove('slide__link_shift');
            slideText2.classList.remove('slide__text_shift');
        }

    })
})
