/* ============================================================
   product-page.js · producto.html
   Galería + zoom · selección color/talle · acordeón · relacionados
   ============================================================ */
import { ready } from "./main.js";
import { $, getParam, formatPrice, discountPct, starsHTML, safe, imgAttrs, productImg } from "./modules/utils.js";
import { getProductById, getByCategory } from "./modules/data.js";
import { cardHTML } from "./modules/products.js";
import { addToCart } from "./modules/cart.js";
import { syncIcons } from "./modules/wishlist.js";
import { initSliders } from "./modules/sliders.js";

let product, selColor, selSize, activeImg = 0;

/* ---- Reseñas de ejemplo ---- */
const SAMPLE_REVIEWS = [
  { name: "Rocío Celeste Lluch", stars: 5, text: "Excelente calidad y gusto en las prendas. ¡Atención increíble!" },
  { name: "Hebe Elina Santucho", stars: 4, text: "Linda ropa, buenos precios." },
  { name: "Anna Laura Fernández", stars: 2, text: "Tuvimos un inconveniente con la atención al ingresar al local. Esperamos que sea algo puntual." }
];

function renderPDP() {
  const off = discountPct(product.price, product.oldPrice);
  selColor = product.colors[0]?.name;
  selSize  = product.sizes[0];

  $("#crumb").innerHTML =
    `<a href="index.html">Inicio</a> / <a href="productos.html?cat=${product.category}">${product.category}</a> / <span>${product.name}</span>`;

  $("#pdp").innerHTML = `
    <div class="pdp__gallery">
      <div class="pdp__main" id="pdpMain">
        <img id="pdpImg" ${imgAttrs(product, 1)} alt="${product.name}">
      </div>
      <div class="pdp__thumbs" id="pdpThumbs">
        ${product.images.map((src, i) =>
          `<button class="pdp__thumb ${i === 0 ? "is-active" : ""}" data-i="${i}">
             <img class="img-cover" ${imgAttrs(product, i + 1)} alt="${product.name} vista ${i + 1}" loading="lazy">
           </button>`).join("")}
      </div>
    </div>

    <div class="pdp__details">
      <span class="card__cat">${product.category}</span>
      <h1 style="margin:.3rem 0 .4rem">${product.name}</h1>
      <div class="pdp__rating">${starsHTML(product.rating)}
        <span>${product.rating} · ${product.reviews} opiniones</span></div>

      <div class="pdp__price">
        <span class="now">${formatPrice(product.price, product.currency)}</span>
        ${product.oldPrice ? `<span class="old">${formatPrice(product.oldPrice, product.currency)}</span>` : ""}
        ${off ? `<span class="off">-${off}%</span>` : ""}
      </div>
      <p class="muted">${product.description}</p>

      <div class="pdp__opt">
        <h4>Color · <span id="colorName" style="text-transform:none;letter-spacing:0;color:var(--text-soft)">${selColor}</span></h4>
        <div class="opt-colors" id="optColors">
          ${product.colors.map((c, i) => `<button class="opt-color ${i === 0 ? "is-active" : ""}"
              style="background:${c.hex}" data-color="${c.name}" title="${c.name}"></button>`).join("")}
        </div>
      </div>

      <div class="pdp__opt">
        <h4>Talle</h4>
        <div class="opt-sizes" id="optSizes">
          ${product.sizes.map((s, i) => `<button class="opt-size ${i === 0 ? "is-active" : ""}" data-size="${s}">${s}</button>`).join("")}
        </div>
      </div>

      <div class="pdp__buy">
        <button class="btn btn--dark btn--block" id="pdpAdd">Agregar al carrito</button>
        <button class="btn btn--light js-wish" data-id="${product.id}" aria-label="Favoritos" style="min-width:52px">
          <i class="fa-regular fa-heart"></i>
        </button>
      </div>

      <p class="muted" style="font-size:.85rem">
        <i class="fa-solid fa-truck" style="color:var(--secondary)"></i>
        Envío gratis desde $90.000 · 6 cuotas sin interés de
        ${formatPrice(Math.round(product.price / 6), product.currency)}
      </p>

      <div class="pdp__accordion" style="margin-top:2rem">
        ${accItem("Descripción", product.description, true)}
        ${accItem("Composición y cuidados", "Materiales nobles seleccionados. Lavar a mano o en ciclo delicado a 30°. No usar secadora. Planchar a temperatura media.")}
        ${accItem("Envíos y cambios", "Despachamos en 24/48hs. Cambios sin cargo dentro de los 30 días con el ticket de compra.")}
      </div>

      <div style="margin-top:1.5rem;display:flex;gap:.8rem;align-items:center">
        <span class="card__cat">Compartir</span>
        <a href="#" class="icon-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" class="icon-btn" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="#" class="icon-btn" aria-label="Pinterest"><i class="fa-brands fa-pinterest"></i></a>
      </div>
    </div>`;

  bindPDP();
  renderReviews();
  syncIcons();
}

function accItem(title, body, open = false) {
  return `
  <div class="acc__item ${open ? "is-open" : ""}">
    <button class="acc__head">${title} <i class="fa-solid fa-plus"></i></button>
    <div class="acc__body"><p>${body}</p></div>
  </div>`;
}

function bindPDP() {
  const mainImg = $("#pdpImg");

  // Thumbs
  $("#pdpThumbs").addEventListener("click", (e) => {
    const t = e.target.closest(".pdp__thumb"); if (!t) return;
    activeImg = +t.dataset.i;
    const { src, fallback } = productImg(product, activeImg + 1);
    if (fallback) mainImg.dataset.fallback = fallback; else mainImg.removeAttribute("data-fallback");
    mainImg.src = src;
    $("#pdpThumbs").querySelectorAll(".pdp__thumb").forEach((x) => x.classList.remove("is-active"));
    t.classList.add("is-active");
  });

  // Zoom al mover el mouse / tap
  const main = $("#pdpMain");
  main.addEventListener("mousemove", (e) => {
    const r = main.getBoundingClientRect();
    mainImg.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`;
    mainImg.style.transform = "scale(1.9)";
  });
  main.addEventListener("mouseleave", () => { mainImg.style.transform = "scale(1)"; });

  // Color / talle
  $("#optColors").addEventListener("click", (e) => {
    const b = e.target.closest(".opt-color"); if (!b) return;
    $("#optColors").querySelectorAll(".opt-color").forEach((x) => x.classList.remove("is-active"));
    b.classList.add("is-active"); selColor = b.dataset.color; $("#colorName").textContent = selColor;
  });
  $("#optSizes").addEventListener("click", (e) => {
    const b = e.target.closest(".opt-size"); if (!b) return;
    $("#optSizes").querySelectorAll(".opt-size").forEach((x) => x.classList.remove("is-active"));
    b.classList.add("is-active"); selSize = b.dataset.size;
  });

  // Agregar al carrito
  $("#pdpAdd").addEventListener("click", () =>
    addToCart({ id: product.id, color: selColor, size: selSize }));

  // Acordeón
  $("#pdp").addEventListener("click", (e) => {
    const head = e.target.closest(".acc__head"); if (!head) return;
    head.parentElement.classList.toggle("is-open");
  });
}

function renderReviews() {
  const box = $("#reviews");
  if (!box) return;
  box.innerHTML = SAMPLE_REVIEWS.map((r) => `
    <div class="review">
      <div class="review__head">
        <span class="review__name">${r.name}</span>
        <span class="review__stars">${starsHTML(r.stars)}</span>
      </div>
      <p>${r.text}</p>
    </div>`).join("");
}

async function renderRelated() {
  const wrap = $("#relatedWrap");
  if (!wrap) return;
  // Misma categoría primero; si hay pocas, completamos con otras prendas.
  const same = (await getByCategory(product.category)).filter((p) => p.id !== product.id);
  const rest = (await getByCategory("all"))
    .filter((p) => p.id !== product.id && p.category !== product.category);
  const list = [...same, ...rest].slice(0, 8);
  wrap.innerHTML = list.map((p) =>
    `<div class="swiper-slide">${cardHTML(p, { aos: false })}</div>`).join("");
}

(async () => {
  await ready;
  const id = getParam("id");
  product = await getProductById(id);

  if (!product) {
    $("#pdp").innerHTML = `<p class="muted" style="text-align:center;padding:4rem 0;grid-column:1/-1">
      Producto no encontrado. <a href="productos.html" class="link-underline">Volver a la tienda</a></p>`;
    return;
  }

  document.title = `${product.name} · LUMÉ`;
  renderPDP();
  await renderRelated();
  syncIcons();
  safe(initSliders, "initSliders(pdp)");
  if (typeof AOS !== "undefined") AOS.refreshHard?.();
})();
