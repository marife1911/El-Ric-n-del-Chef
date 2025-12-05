// Abrir / cerrar menú móvil
document.getElementById("btn-menu").addEventListener("click", function() {
    document.getElementById("menu").classList.toggle("active");
});

// Carrusel
let slideIndex = 0;
let slides = document.querySelectorAll(".slide");

function showSlide(n) {
    slides.forEach(slide => slide.classList.remove("active"));
    slides[n].classList.add("active");
}

function nextSlide() {
    slideIndex = (slideIndex + 1) % slides.length;
    showSlide(slideIndex);
}

function prevSlide() {
    slideIndex = (slideIndex - 1 + slides.length) % slides.length;
    showSlide(slideIndex);
}

setInterval(nextSlide, 4000);

