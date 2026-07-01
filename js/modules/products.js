/* ============================================================
   products.js · Template de card + renderizado de grids
   Reutilizado por: home, página de productos, relacionados, quick view
   ============================================================ */
import { formatPrice, discountPct, imgAttrs } from "./utils.js";
import { isWished } from "./wishlist.js";

/* ---------- Template de una card (string HTML) ---------- */
export function cardHTML(p, { aos = true } = {}) {
  const off = discountPct(p.price, p.oldPrice);
  const wished = isWished(p.id);

  const badges = [];
  if (p.badge === "new")  badges.push(`<span class="badge badge--new">Nuevo</span>`);
  if (p.badge === "sale") badges.push(`<span class="badge badge--sale">Sale</span>`);
  if (off)                badges.push(`<span class="badge badge--off">-${off}%</span>`);

  const colors = p.colors.map((c) =>
    `<span class="swatch" style="background:${c.hex}" title="${c.name}"></span>`).join("");

  const price = `
    <span class="now">${formatPrice(p.price, p.currency)}</span>
    ${p.oldPrice ? `<span class="old">${formatPrice(p.oldPrice, p.currency)}</span>` : ""}
    ${off ? `<span class="off">-${off}%</span>` : ""}`;

  return `
  <article class="card" data-id="${p.id}" ${aos ? 'data-aos="fade-up"' : ""}>
    <div class="card__media">
      <a class="card__link" href="producto.html?id=${p.id}" aria-label="${p.name}">
        <img class="card__img card__img--main"  ${imgAttrs(p, 1)} alt="${p.name}" loading="lazy">
        <img class="card__img card__img--hover" ${imgAttrs(p, 2)} alt="" loading="lazy" aria-hidden="true">
      </a>
      ${badges.length ? `<div class="card__badges">${badges.join("")}</div>` : ""}
      <div class="card__actions">
        <button class="card__act js-wish ${wished ? "is-active" : ""}" data-id="${p.id}" aria-label="Favoritos">
          <i class="${wished ? "fa-solid" : "fa-regular"} fa-heart"></i>
        </button>
        <button class="card__act js-quick" data-id="${p.id}" aria-label="Vista rápida">
          <i class="fa-regular fa-eye"></i>
        </button>
      </div>
      <button class="card__add js-add" data-id="${p.id}">Agregar al carrito</button>
    </div>
    <div class="card__info">
      <span class="card__cat">${p.category}</span>
      <h3 class="card__name"><a href="producto.html?id=${p.id}">${p.name}</a></h3>
      <div class="card__price">${price}</div>
      <div class="card__colors">${colors}</div>
    </div>
  </article>`;
}

/* ---------- Renderiza una lista en un contenedor ---------- */
export function renderGrid(container, list, opts) {
  if (!container) return;
  if (!list.length) {
    container.innerHTML = `<p class="muted" style="grid-column:1/-1;text-align:center;padding:3rem 0">
      No encontramos productos con ese criterio.</p>`;
    return;
  }
  container.innerHTML = list.map((p) => cardHTML(p, opts)).join("");
}
