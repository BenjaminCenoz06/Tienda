/* ============================================================
   header.js · Sticky shrink + buscador desplegable
   ============================================================ */
import { $ } from "./utils.js";

export function initHeader() {
  const header = $("#header");
  if (!header) return;

  /* ---- Shrink al hacer scroll ---- */
  let lastY = 0;
  const onScroll = () => {
    const y = window.scrollY;
    header.classList.toggle("is-shrink", y > 20);
    lastY = y;
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* ---- Buscador desplegable ---- */
  const bar = $("#searchBar");
  const input = $("#searchInput");
  const open = () => {
    bar.hidden = false;
    bar.classList.add("is-open");
    setTimeout(() => input?.focus(), 50);
  };
  const close = () => {
    bar.classList.remove("is-open");
    bar.hidden = true;
    if (input) input.value = "";
    $("#searchResults").innerHTML = "";
  };

  document.querySelectorAll(".js-search-toggle").forEach((b) =>
    b.addEventListener("click", () => (bar.hidden ? open() : close())));
  $(".js-search-close")?.addEventListener("click", close);
  document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !bar.hidden) close(); });

  /* ---- Botón favoritos: lleva a la vista filtrada ---- */
  $(".js-wish-open")?.addEventListener("click", () => {
    location.href = "productos.html?wishlist=1";
  });
}
