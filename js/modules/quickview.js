/* ============================================================
   quickview.js · Modal de vista rápida del producto
   ============================================================ */
import { $, formatPrice, discountPct, starsHTML, lockScroll, unlockScroll, productImg } from "./utils.js";
import { getProductById } from "./data.js";
import { addToCart } from "./cart.js";

let modal, selColor, selSize;

function ensureModal() {
  if (modal) return modal;
  modal = document.createElement("div");
  modal.className = "modal";
  modal.id = "quickModal";
  modal.setAttribute("role", "dialog");
  modal.setAttribute("aria-modal", "true");
  modal.innerHTML = `<div class="modal__dialog">
    <div class="modal__media"><img id="qvImg" src="" alt=""></div>
    <div class="modal__body" id="qvBody"></div>
  </div>`;
  document.body.appendChild(modal);

  modal.addEventListener("click", (e) => {
    if (e.target === modal || e.target.closest(".modal__close")) close();
  });
  return modal;
}

function close() {
  modal?.classList.remove("is-open");
  if (!$(".drawer.is-open")) unlockScroll();
}

async function open(id) {
  const p = await getProductById(id);
  if (!p) return;
  ensureModal();
  selColor = p.colors[0]?.name;
  selSize  = p.sizes[0];

  const off = discountPct(p.price, p.oldPrice);
  const cover = productImg(p, 1);
  const qvImg = $("#qvImg");
  if (cover.fallback) qvImg.dataset.fallback = cover.fallback; else qvImg.removeAttribute("data-fallback");
  qvImg.src = cover.src;
  qvImg.alt = p.name;

  $("#qvBody").innerHTML = `
    <button class="modal__close" aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
    <span class="card__cat">${p.category}</span>
    <h2 style="margin:.3rem 0 .5rem">${p.name}</h2>
    <div class="pdp__rating">${starsHTML(p.rating)} <span>(${p.reviews})</span></div>
    <div class="pdp__price">
      <span class="now">${formatPrice(p.price, p.currency)}</span>
      ${p.oldPrice ? `<span class="old">${formatPrice(p.oldPrice, p.currency)}</span>` : ""}
      ${off ? `<span class="off">-${off}%</span>` : ""}
    </div>
    <p class="muted" style="margin-bottom:1rem">${p.description}</p>

    <div class="pdp__opt">
      <h4>Color</h4>
      <div class="opt-colors" id="qvColors">
        ${p.colors.map((c, i) => `<button class="opt-color ${i === 0 ? "is-active" : ""}"
            style="background:${c.hex}" data-color="${c.name}" title="${c.name}"></button>`).join("")}
      </div>
    </div>
    <div class="pdp__opt">
      <h4>Talle</h4>
      <div class="opt-sizes" id="qvSizes">
        ${p.sizes.map((s, i) => `<button class="opt-size ${i === 0 ? "is-active" : ""}" data-size="${s}">${s}</button>`).join("")}
      </div>
    </div>

    <button class="btn btn--dark btn--block" id="qvAdd" style="margin-top:1rem">Agregar al carrito</button>
    <a href="producto.html?id=${p.id}" class="link-underline" style="display:inline-block;margin-top:1rem">Ver detalle completo</a>
  `;

  // Selección de color / talle
  $("#qvColors").addEventListener("click", (e) => {
    const b = e.target.closest(".opt-color"); if (!b) return;
    $("#qvColors").querySelectorAll(".opt-color").forEach((x) => x.classList.remove("is-active"));
    b.classList.add("is-active"); selColor = b.dataset.color;
  });
  $("#qvSizes").addEventListener("click", (e) => {
    const b = e.target.closest(".opt-size"); if (!b) return;
    $("#qvSizes").querySelectorAll(".opt-size").forEach((x) => x.classList.remove("is-active"));
    b.classList.add("is-active"); selSize = b.dataset.size;
  });
  $("#qvAdd").addEventListener("click", () => {
    addToCart({ id: p.id, color: selColor, size: selSize });
    close();
  });

  modal.classList.add("is-open");
  lockScroll();
}

export function initQuickView() {
  // Delegación: botones .js-quick de cualquier card
  document.addEventListener("click", (e) => {
    const btn = e.target.closest(".js-quick");
    if (!btn) return;
    e.preventDefault();
    open(btn.dataset.id);
  });
  // Cerrar con ESC
  document.addEventListener("keydown", (e) => { if (e.key === "Escape") close(); });
}
