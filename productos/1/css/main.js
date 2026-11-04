// Primer paso header EMPIEZA
const menuBtn = document.getElementById("menu-btn");
const navLinks = document.getElementById("nav-links");
const menuBtnIcon = menuBtn.querySelector("i");

menuBtn.addEventListener("click", (e)=> {
    navLinks.classList.toggle("open");

    const isOpen = navLinks.classList.contains("open");
    menuBtnIcon.setAttribute("class", isOpen ? "ri-close-line": "ri-menu-line");
})

navLinks.addEventListener("click", (e)=> {
    navLinks.classList.remove("open");
    menuBtnIcon.setAttribute("class", "ri-menu-line");
})
// Primer paso header TERMINA

// Segundo paso des EMPIEZA
const sr = ScrollReveal({
    distance: "60px",
    duration: 1000,
    easing: "ease-out",
    origin: "bottom",
    reset: false
});

sr.reveal(".about_container .section_header", {
    delay: 200
});

sr.reveal(".about_container .section_description", {
    delay: 400,
    interval: 200
});

sr.reveal(".about_container .brand-logo", {
    delay: 800,
    scale: 0.9
});
// Segundo paso des TERMINA

// Cuarto paso service EMPIEZA
sr.reveal(".service_container .section_header", {
    delay: 200
});

sr.reveal(".service_container .section_description", {
    delay: 500
});

sr.reveal(".service_card", {
    duration: 1000,
    delay: 1000,
    interval: 500,
});
// Cuarto paso service TERMINA

// Quinto paso clientes EMPIEZA
const swiper = new Swiper(".swiper", {
    loop: true,
    spaceBetween: 30,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
});

const instagram = document.querySelector(".instagram_flex");

Array.from(instagram.children).forEach((item) => {
    const duplicateNode = item.cloneNode(true);
    duplicateNode.setAttribute("aria-hidden", true);
    instagram.appendChild(duplicateNode);
});
