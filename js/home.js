/* ============================================================
   home.js · Renderizado específico de index.html
   Categorías · Best sellers (slider) · Novedades (grid)
   ============================================================ */
import { ready } from "./main.js";
import { $, safe } from "./modules/utils.js";
import { getCategories, getProducts } from "./modules/data.js";
import { API_BASE } from "./config.js";
import { cardHTML, renderGrid } from "./modules/products.js";
import { syncIcons } from "./modules/wishlist.js";
import { initSliders } from "./modules/sliders.js";

async function renderCategories() {
  const box = $("#catScroll");
  if (!box) return;
  const cats = await getCategories();
  box.innerHTML = cats.map((c) => `
    <a class="cat-card" href="productos.html?cat=${c.slug}" data-aos="fade-up">
      <img src="${c.image}" alt="${c.name}" loading="lazy">
      <span class="cat-card__label">
        <span class="name">${c.name}</span><br>
        <span class="tag">${c.tagline}</span>
      </span>
    </a>`).join("");
}

async function renderBestSellers() {
  const wrap = $("#bestWrap");
  if (!wrap) return;
  const list = (await getProducts()).filter((p) => p.bestseller).slice(0, 8);
  wrap.innerHTML = list.map((p) =>
    `<div class="swiper-slide">${cardHTML(p, { aos: false })}</div>`).join("");
}

async function renderNewArrivals() {
  const grid = $("#newGrid");
  if (!grid) return;
  const list = (await getProducts())
    .filter((p) => p.badge === "new" || p.badge === "sale").slice(0, 8);
  renderGrid(grid, list);
}

async function renderHeroBanners() {
  const wrapper = document.querySelector(".hero .swiper-wrapper");
  if (!wrapper) return;
  try {
    // Banners dinámicos: desde la API PHP si hay backend, o el JSON local.
    // Si no hay ninguno, se conserva el hero por defecto del HTML.
    const url = API_BASE ? `${API_BASE}/api/banners.php?action=active` : "data/banners.json";
    const res = await fetch(url);
    if (!res.ok) return;
    const raw = await res.json();
    const banners = Array.isArray(raw) ? raw : raw.data;

    const esc = (s) => (s || "").replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");

    if (banners && banners.length > 0) {
      wrapper.innerHTML = banners.map((b, i) => `
        <div class="swiper-slide hero-slide">
          <div class="hero-slide__media">
            <img src="${b.imagen}" alt="${esc(b.titulo)}" ${i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'}>
          </div>
          <div class="container-x hero-slide__content">
            ${b.subtitulo ? `<span class="eyebrow hero-slide__eyebrow">${esc(b.subtitulo)}</span>` : ""}
            ${b.titulo ? `<h1 class="hero-slide__title">${esc(b.titulo)}</h1>` : ""}
            <div class="hero-slide__actions">
              ${b.texto_boton && b.link ? `<a href="${b.link}" class="btn btn--light">${esc(b.texto_boton)}</a>` : ""}
            </div>
          </div>
        </div>`).join("");
    }
  } catch {
    // Sin banners dinámicos: se mantiene el hero estático del HTML.
  }
}

(async () => {
  await ready;                 // header/drawers/carrito ya disponibles
  await Promise.all([renderCategories(), renderBestSellers(), renderNewArrivals(), renderHeroBanners()]);
  syncIcons();                 // refleja favoritos en las cards recién creadas
  safe(initSliders, "initSliders(home)"); // arma el slider de best sellers
  if (typeof AOS !== "undefined") AOS.refreshHard?.();
})();
