// Gallery Section (Full Screen Image Logic).
const bgScreenEl = document.querySelector(".js-full-image");
const imageEls = document.querySelectorAll(".gallery-image");
const closeEl = document.querySelector(".js-close");

imageEls.forEach((imgEl) => {
    imgEl.addEventListener("click", () => {
        const el = document.createElement("img");
        el.src = imgEl.src;
        el.alt = imgEl.alt;
        bgScreenEl.appendChild(el);
        bgScreenEl.style.display = "flex";
    });
});

closeEl.addEventListener("click", () => {
    bgScreenEl.removeChild(bgScreenEl.querySelector("img"));
    bgScreenEl.style.display = "none";
});