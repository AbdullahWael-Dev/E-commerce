var swiper = new Swiper(".mySwiper", {
    spaceBetween: 30,
    centeredSlides: true,
    loop: true,
    effect: "fade",
    autoplay: {
        delay: 8000,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});
const sr = ScrollReveal({
  origin: "left",
  distance: "50px",
  duration: 2500,
  delay: 150,
});
sr.reveal(".grid-77", { origin: "left" });
sr.reveal(".grid-66 ", { origin: "right" });
sr.reveal(".right-revale ", { origin: "right" });
sr.reveal(".ads-2 , .ads", { origin: "top" });
sr.reveal(".right-revale ", { origin: "left" });
sr.reveal(".left-revale ", { origin: "right" });
sr.reveal(".grid-22 ", { origin: "top" });
