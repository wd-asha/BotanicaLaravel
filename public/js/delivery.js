let autoRotate = document.querySelector('#autoRotate');
let autoColor = document.querySelector('#autoColor');
const windowInnerHeight = document.documentElement.clientHeight;
window.addEventListener('scroll', function () {
    let actions = document.querySelector('#actions');
    let rectActions = actions.getBoundingClientRect();
    let yPositionActions = rectActions.top;
    let imageRun = 0;

    if(yPositionActions > (windowInnerHeight / 1.000001)) {
        imageRun = 1;
    }
    if(yPositionActions < (windowInnerHeight / 1.5)) {
        imageRun = 2;
    }

    switch (imageRun) {
        case 1:
            autoRotate.classList.add('autoRotateReverse');
            autoColor.classList.remove('autoColor');
            autoRotate.classList.remove('autoRotate');
            break;
        case 2:
            autoRotate.classList.remove('autoRotateReverse');
            autoRotate.classList.add('autoRotate');
            autoColor.classList.add('autoColor');
            break;
    }




    /*if( (yPositionActions < (windowInnerHeight / 1.8)) && (yPositionActions < (windowInnerHeight / 2.1)) ) {
        autoRotate.classList.add('autoRotate4');
    }else{
        autoRotate.classList.remove('autoRotate4');
    }*/

});