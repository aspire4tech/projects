// Hero Slider Logic
const heroSliderEl = document.querySelector(".js-hero-slider-container");
const heroSlideEls = document.querySelectorAll(".js-slide");
const dotEls = document.querySelectorAll(".js-dot");
const slideCount = heroSlideEls.length;
let slideIndex = 1;
let timeoutId;

// Function to update slides
function updateSlide(){
    timeoutId = setTimeout(() => {
        dotEls.forEach((dotEl) => {
            dotEl.classList.remove("active");
        });

        heroSliderEl.style.transform = `translateX(-${slideIndex * 100}%)`;
        dotEls[slideIndex].classList.add("active");
        slideIndex++;

        if(slideIndex === slideCount){
            slideIndex = 0;
        }

        // console.log((Math.floor(Date.now() / 1000)) % 60);

        updateSlide();
    }, 5000);
}

updateSlide();

// Dot navigation Functionality
dotEls.forEach((dotEl, idx) => {
    dotEl.addEventListener("click", () => {
        clearTimeout(timeoutId);

        slideIndex = idx;

        dotEls.forEach((dotEl) => {
            dotEl.classList.remove("active");
        });

        heroSliderEl.style.transform = `translateX(-${slideIndex * 100}%)`;
        dotEls[slideIndex].classList.add("active");

        updateSlide();
    });
});