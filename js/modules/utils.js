/* ============================================================
   utils.js · Helpers compartidos por todos los módulos
   ============================================================ */
import { IMAGE_MODE } from "../config.js";

/* ---------- IMÁGENES DE PRODUCTO ----------
   Devuelve { src, fallback } según el modo elegido en config.js.
   En modo "local" apunta a /img/<id>-<n>.jpg y deja la foto de
   catálogo como respaldo (data-fallback) por si todavía no subiste esa. */
export const localImg = (id, n) => `img/${id}-${n}.jpg`;
export function productImg(p, n) {
  const stock = p.images[n - 1] || p.images[0];
  return IMAGE_MODE === "local"
    ? { src: localImg(p.id, n), fallback: stock }
    : { src: stock, fallback: "" };
}
// Atributos listos para inyectar en un <img>
export const imgAttrs = (p, n) => {
  const { src, fallback } = productImg(p, n);
  return `src="${src}"${fallback ? ` data-fallback="${fallback}"` : ""}`;
};

// Selectores cortos
export const $  = (sel, ctx = document) => ctx.querySelector(sel);
export const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

/**
 * safe(): envuelve cada init en try/catch.
 * Si un módulo falla, el resto de la página sigue funcionando.
 */
export function safe(fn, name = fn.name) {
  try {
    return fn();
  } catch (err) {
    console.error(`[LUMÉ] Error en "${name}":`, err);
  }
}

// Formato de precio (es-AR con separador de miles)
export const formatPrice = (n, currency = "$") =>
  `${currency}${Number(n).toLocaleString("es-AR")}`;

// % de descuento
export const discountPct = (price, oldPrice) =>
  oldPrice ? Math.round((1 - price / oldPrice) * 100) : 0;

// localStorage seguro (no rompe en modo privado)
export const store = {
  get(key, fallback = null) {
    try { return JSON.parse(localStorage.getItem(key)) ?? fallback; }
    catch { return fallback; }
  },
  set(key, val) {
    try { localStorage.setItem(key, JSON.stringify(val)); } catch { /* noop */ }
  }
};

// Lee el parámetro ?id= u otro de la URL
export const getParam = (key) => new URLSearchParams(location.search).get(key);

// Debounce para inputs (búsqueda, scroll)
export function debounce(fn, wait = 200) {
  let t;
  return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), wait); };
}

// Estrellas de rating en HTML
export function starsHTML(rating) {
  const full = Math.floor(rating);
  const half = rating % 1 >= 0.5;
  let s = "";
  for (let i = 0; i < full; i++) s += '<i class="fa-solid fa-star"></i>';
  if (half) s += '<i class="fa-solid fa-star-half-stroke"></i>';
  for (let i = full + (half ? 1 : 0); i < 5; i++) s += '<i class="fa-regular fa-star"></i>';
  return s;
}

/* ---------- TOAST ---------- */
let toastWrap;
export function toast(message, icon = "fa-circle-check") {
  if (!toastWrap) {
    toastWrap = document.createElement("div");
    toastWrap.className = "toast-wrap";
    document.body.appendChild(toastWrap);
  }
  const el = document.createElement("div");
  el.className = "toast";
  el.setAttribute("role", "status");
  el.innerHTML = `<i class="fa-solid ${icon}"></i><span>${message}</span>`;
  toastWrap.appendChild(el);
  requestAnimationFrame(() => el.classList.add("is-show"));
  setTimeout(() => {
    el.classList.remove("is-show");
    el.addEventListener("transitionend", () => el.remove(), { once: true });
  }, 2600);
}

/* ---------- Control de scroll del body (drawers/modales) ---------- */
export const lockScroll   = () => document.body.classList.add("no-scroll");
export const unlockScroll = () => document.body.classList.remove("no-scroll");
