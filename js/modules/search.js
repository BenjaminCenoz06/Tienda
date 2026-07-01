/* ============================================================
   search.js · Búsqueda instantánea (mientras se escribe)
   Filtra por nombre y categoría sobre los datos en memoria.
   ============================================================ */
import { $, debounce, formatPrice, imgAttrs } from "./utils.js";
import { getProducts } from "./data.js";

function resultHTML(p) {
  return `
  <a class="search-result" href="producto.html?id=${p.id}">
    <img ${imgAttrs(p, 1)} alt="${p.name}" loading="lazy">
    <div>
      <div class="name">${p.name}</div>
      <div class="cat">${p.category}</div>
    </div>
    <div class="price">${formatPrice(p.price, p.currency)}</div>
  </a>`;
}

async function run(term, box) {
  const q = term.trim().toLowerCase();
  if (!q) { box.innerHTML = ""; return; }
  const list = await getProducts();
  const hits = list.filter((p) =>
    p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q)
  ).slice(0, 6);

  box.innerHTML = hits.length
    ? hits.map(resultHTML).join("")
    : `<p class="search-empty">Sin resultados para “${term}”.</p>`;
}

export function initSearch() {
  const input = $("#searchInput");
  const box = $("#searchResults");
  if (input && box) {
    input.addEventListener("input", debounce((e) => run(e.target.value, box), 180));
  }

  // El buscador del menú lateral redirige a la página de productos
  const menuSearch = document.querySelector(".js-menu-search");
  menuSearch?.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && e.target.value.trim()) {
      location.href = `productos.html?q=${encodeURIComponent(e.target.value.trim())}`;
    }
  });
}
