let reviewForm = document.getElementById("reviewForm");

let rating = document.getElementById("rating");
let stars = document.querySelectorAll(".star");


stars.forEach(star => {
    if (star.dataset.value <= rating.value) {
        star.classList.remove("text-gray-400");
        star.classList.add("text-yellow-500");
    }
});


stars.forEach(star => {
    star.addEventListener("click", function() {
        rating.value = this.dataset.value;
        star.classList.remove("text-gray-400");
        star.classList.add("text-yellow-500");

        stars.forEach(s => {
            if (s.dataset.value <= star.dataset.value) {
                s.classList.remove("text-gray-400");
                s.classList.add("text-yellow-500");
            } else {
                s.classList.add("text-gray-400");
                s.classList.remove("text-yellow-500");
            }
        });
    });
});