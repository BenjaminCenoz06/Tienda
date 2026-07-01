/* ============================================================
   sliders.js · Inicializa los carruseles SwiperJS (idempotente)
   - Hero: fade automático, swipe en mobile
   - Best sellers / relacionados: slides responsive con autoplay
   Marca cada nodo ya inicializado para poder llamarse varias veces
   (las páginas lo invocan tras renderizar sus grids dinámicos).
   ============================================================ */

export function initSliders() {
  if (typeof Swiper === "undefined") return; // CDN no cargado: degradación elegante

  // ---- HERO ----
  const hero = document.querySelector(".hero .swiper");
  if (hero && !hero.dataset.inited) {
    hero.dataset.inited = "1";
    new Swiper(hero, {
      loop: true,
      effect: "fade",
      fadeEffect: { crossFade: true },
      speed: 900,
      autoplay: { delay: 5000, disableOnInteraction: false },
      pagination: { el: hero.querySelector(".swiper-pagination"), clickable: true },
      keyboard: { enabled: true }
    });
  }

  // ---- Carruseles de productos (best sellers, relacionados) ----
  document.querySelectorAll(".product-swiper").forEach((el) => {
    if (el.dataset.inited) return;
    if (!el.querySelector(".swiper-slide")) return; // aún sin contenido
    el.dataset.inited = "1";
    new Swiper(el, {
      slidesPerView: 1.6,
      spaceBetween: 14,
      autoplay: el.dataset.autoplay === "true"
        ? { delay: 3500, disableOnInteraction: false }
        : false,
      navigation: {
        nextEl: el.parentElement.querySelector(".swiper-next"),
        prevEl: el.parentElement.querySelector(".swiper-prev")
      },
      breakpoints: {
        480:  { slidesPerView: 2.2, spaceBetween: 16 },
        768:  { slidesPerView: 3,   spaceBetween: 20 },
        1024: { slidesPerView: 4,   spaceBetween: 24 }
      }
    });
  });
}
