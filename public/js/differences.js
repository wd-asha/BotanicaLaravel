let  differencesImage1 = document.querySelector('#differencesImage1');
let  differencesImage2 = document.querySelector('#differencesImage2');
let  differencesImage3 = document.querySelector('#differencesImage3');
let  differencesItems = document.querySelectorAll('.differences__item');

function resetItems() {
    differencesItems.forEach(item => {
        item.classList.remove('item-active');
    });
}

differencesItems.forEach(item => {
    item.addEventListener('click', function () {
        if(this.id === 'differencesItem1') {
            resetItems();
            this.classList.add('item-active');
            differencesImage1.classList.add('image__show');
            differencesImage2.classList.remove('image__show');
            differencesImage3.classList.remove('image__show');
        }
        if(this.id === 'differencesItem2') {
            resetItems();
            this.classList.add('item-active');
            differencesImage2.classList.add('image__show');
            differencesImage1.classList.remove('image__show');
            differencesImage3.classList.remove('image__show');
        }
        if(this.id === 'differencesItem3') {
            resetItems();
            this.classList.add('item-active');
            differencesImage3.classList.add('image__show');
            differencesImage2.classList.remove('image__show');
            differencesImage1.classList.remove('image__show');
        }

    })
});