/* ============================================================
   menu.js · Drawer de menú mobile (full-screen lateral)
   Construye las categorías desde categories.json + acordeón
   ============================================================ */
import { $, lockScroll, unlockScroll } from "./utils.js";
import { getCategories } from "./data.js";

// Subcategorías de ejemplo (en producción vendrían del backend)
const SUBS = {
  vestidos:   ["Cortos", "Midi", "Largos", "Fiesta"],
  sweaters:   ["Cuello alto", "Oversize", "Cardigans"],
  abrigos:    ["Tapados", "Blazers", "Camperas"],
  jeans:      ["Wide leg", "Skinny", "Mom"],
  pantalones: ["Sastreros", "Cargo", "Palazzo"],
  remeras:    ["Básicas", "Estampadas", "Manga larga"],
  accesorios: ["Bolsos", "Pañuelos", "Bijou"]
};

async function buildNav() {
  const nav = $("#menuNav");
  if (!nav) return;
  const cats = await getCategories();

  nav.innerHTML = cats.map((c) => {
    const subs = (SUBS[c.slug] || []).map((s) =>
      `<a href="productos.html?cat=${c.slug}">${s}</a>`).join("");
    return `
    <div class="menu-nav__item">
      <button class="menu-nav__link js-cat-toggle" aria-expanded="false">
        <i class="fa-solid ${c.icon}"></i>
        <span>${c.name}</span>
        <i class="fa-solid fa-chevron-right chev"></i>
      </button>
      <div class="submenu">
        ${subs}
        <a href="productos.html?cat=${c.slug}"><strong>Ver todo ${c.name}</strong></a>
      </div>
    </div>`;
  }).join("");

  // Acordeón de subcategorías
  nav.addEventListener("click", (e) => {
    const btn = e.target.closest(".js-cat-toggle");
    if (!btn) return;
    const item = btn.parentElement;
    const open = item.classList.toggle("is-open");
    btn.setAttribute("aria-expanded", open);
  });
}

export async function initMenu() {
  await buildNav();

  const drawer = $("#menuDrawer");
  const overlay = $("#overlay");

  const open = () => {
    drawer?.classList.add("is-open");
    overlay?.classList.add("is-open");
    $("#menuBtn")?.setAttribute("aria-expanded", "true");
    lockScroll();
  };
  const close = () => {
    drawer?.classList.remove("is-open");
    $("#menuBtn")?.setAttribute("aria-expanded", "false");
    if (!document.querySelector(".drawer.is-open")) { overlay?.classList.remove("is-open"); unlockScroll(); }
  };

  $("#menuBtn")?.addEventListener("click", open);
  $("#menuClose")?.addEventListener("click", close);
  overlay?.addEventListener("click", close);
  document.addEventListener("keydown", (e) => { if (e.key === "Escape") close(); });
}
