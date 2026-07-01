/* ============================================================
   animations.js · AOS (scroll reveal) + microanimación GSAP del hero
   Suave, sin exageraciones. Degrada bien si las libs no cargan.
   ============================================================ */

export function initAnimations() {
  // ---- AOS: reveal al hacer scroll ----
  if (typeof AOS !== "undefined") {
    AOS.init({
      duration: 700,
      easing: "ease-out-cubic",
      once: true,
      offset: 60,
      disable: () => window.matchMedia("(prefers-reduced-motion: reduce)").matches
    });
  }

  // ---- GSAP: entrada escalonada del primer hero ----
  if (typeof gsap !== "undefined" && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    const targets = document.querySelectorAll(".swiper-slide-active .hero-slide__content > *");
    if (targets.length) {
      gsap.from(targets, {
        y: 28, opacity: 0, duration: 0.9, ease: "power3.out", stagger: 0.12, delay: 0.2
      });
    }
  }
}
