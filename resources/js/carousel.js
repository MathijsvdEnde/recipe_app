document.addEventListener('DOMContentLoaded', function () {

    const buttons = document.querySelectorAll("[data-carousel-button]");

    buttons.forEach(button => {
        button.addEventListener("click", function() {
            const offset = button.dataset.carouselButton === "next" ? 1 : -1;
            const slides = button.closest("[data-carousel]").querySelector("[data-slides]");

            const activeSlide = slides.querySelector("[data-active]");
            let newIndex = [...slides.children].indexOf(activeSlide) + offset;

            if (newIndex < 0) { newIndex = slides.children.length - 1; }
            if (newIndex >= slides.children.length) { newIndex = 0; }

            slides.children[newIndex].dataset.active = true;
            slides.children[newIndex].classList.remove("opacity-0", "delay-200");
            slides.children[newIndex].classList.add("z-1", "delay-0");

            delete activeSlide.dataset.active;        
            activeSlide.classList.remove("z-1", "delay-0");
            activeSlide.classList.add("opacity-0", "delay-200");

        });
    });

});
