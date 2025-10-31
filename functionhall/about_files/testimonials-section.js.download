const slideEls = document.querySelectorAll(".js-testimonial-slide");
const nextEl = document.querySelector(".js-next");
const prevEl = document.querySelector(".js-prev");
let index = 0;
let translate = 0;

nextEl.addEventListener("click", () => {
    translate += 100;
    index++;

    if(index === slideEls.length){
        translate = 0;
        index = 0;
    }

    slideEls.forEach((slideEl) => {
        slideEl.style.transform = `translateX(-${translate}%)`;
    })
})

prevEl.addEventListener("click", () => {
    if(index === 0){
        translate = 0;
        index = 0;
    }

    translate -= 100;
    index--;

    slideEls.forEach((slideEl) => {
        slideEl.style.transform = `translateX(-${translate}%)`;
    })
})