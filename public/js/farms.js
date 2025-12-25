let  farmsTab1 = document.querySelector('#farmsTab1');
let  farmsTab2 = document.querySelector('#farmsTab2');
let  farmsTab3 = document.querySelector('#farmsTab3');
let  farmsTab4 = document.querySelector('#farmsTab4');
let  farmsVegetable = document.querySelector('#farmsVegetable');
let  farmsDrinks = document.querySelector('#farmsDrinks');
let  farmsMeat = document.querySelector('#farmsMeat');
let  farmsFish = document.querySelector('#farmsFish');
let  farmsTabs = document.querySelectorAll('.farms__tab');
let  farmsItems = document.querySelectorAll('.farms__items');

function resetTabs() {
    farmsTabs.forEach(item => {
        item.classList.remove('tab-active');
    });
}

function resetFarmsItems() {
    farmsItems.forEach(item => {
        item.classList.remove('farms-active');
    });
}

farmsTabs.forEach(item => {
    item.addEventListener('click', function (el) {
        el.preventDefault();
        resetTabs();
        this.classList.add('tab-active');
        resetFarmsItems();
        if(this.id === 'farmsTab1') {
            farmsVegetable.classList.add('farms-active');
        }
        if(this.id === 'farmsTab2') {
            farmsDrinks.classList.add('farms-active');
        }
        if(this.id === 'farmsTab3') {
            farmsMeat.classList.add('farms-active');
        }
        if(this.id === 'farmsTab4') {
            farmsFish.classList.add('farms-active');
        }
    })
});