// Переключаем фотографии по кругу.
const slides = document.querySelectorAll('.slide');
let current = 0;

function changeSlide(step) {
    slides[current].hidden = true;
    current += step;
    if (current >= slides.length) current = 0;
    if (current < 0) current = slides.length - 1;
    slides[current].hidden = false;
}

document.getElementById('prev').onclick = function () {
    changeSlide(-1);
};
document.getElementById('next').onclick = function () {
    changeSlide(1);
};
