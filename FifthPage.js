const imgSlider = document.querySelector('.imgSlider');
const items = document.querySelectorAll('.imgInner');
const imgItems = document.querySelectorAll('.imgItem');
const infoItems = document.querySelectorAll('.infoCard');

const nextBtn = document.querySelector('.nextArrow');
const prevBtn = document.querySelector('.prevArrow');

let colors = ['#3674be', '#d26181', '#ceb13d', '#c6414c', '#171f2b', '#50aa61'];
let indexSlider = 0;
let index = 0;

const slider = () => {
    imgSlider.style.transform = `rotate(${indexSlider * 60}deg)`;

    items.forEach(item => {
        item.style.transform = `rotate(${indexSlider * -60}deg)`;
    });

    document.querySelector('.imgItem.active').classList.remove('active');
    imgItems[index].classList.add('active');

    document.querySelector('.infoCard.active').classList.remove('active');
    infoItems[index].classList.add('active');

    document.body.style.background = colors[index];
}

nextBtn.addEventListener('click', () => {
    indexSlider++;
    index++;
    if (index > imgItems.length - 1) {
        index = 0;
    }

    slider();
});

prevBtn.addEventListener('click', () => {
    indexSlider--;
    index--;
    if (index < 0) {
        index = imgItems.length - 1;
    }

    slider();
});
