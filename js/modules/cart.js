/* ============================================================
   cart.js · Carrito (estado + render del drawer + persistencia)
   ============================================================ */
import { $, store, formatPrice, toast, lockScroll, unlockScroll, productImg } from "./utils.js";
import { getProductById, getConfig } from "./data.js";

const KEY = "lume_cart";
/* items: [{ id, name, price, currency, image, color, size, qty }] */
let items = store.get(KEY, []);

/* ---------- Estado ---------- */
const count = () => items.reduce((n, i) => n + i.qty, 0);
const subtotal = () => items.reduce((n, i) => n + i.price * i.qty, 0);
const lineKey = (i) => `${i.id}|${i.color}|${i.size}`;

function persist() { store.set(KEY, items); updateBadge(); render(); }

function updateBadge() {
  const badge = $("#cartCount");
  if (!badge) return;
  badge.textContent = count();
  badge.classList.toggle("is-active", count() > 0);
}

/* ---------- API pública ---------- */
export async function addToCart({ id, color, size, qty = 1 }) {
  const p = await getProductById(id);
  if (!p) return;
  const cover = productImg(p, 1);
  const item = {
    id: p.id,
    name: p.name,
    price: p.price,
    currency: p.currency,
    image: cover.src,
    fallback: cover.fallback || "",
    color: color || p.colors[0]?.name || "",
    size: size || p.sizes[0] || "",
    qty
  };
  const existing = items.find((i) => lineKey(i) === lineKey(item));
  if (existing) existing.qty += qty;
  else items.push(item);
  persist();
  toast(`${p.name} agregado al carrito`);
  openCart();
}

function changeQty(key, delta) {
  const it = items.find((i) => lineKey(i) === key);
  if (!it) return;
  it.qty += delta;
  if (it.qty < 1) items = items.filter((i) => lineKey(i) !== key);
  persist();
}

function removeItem(key) {
  items = items.filter((i) => lineKey(i) !== key);
  persist();
  toast("Producto eliminado", "fa-trash");
}

/* ---------- Render del drawer ---------- */
function render() {
  const body = $("#cartBody");
  const foot = $("#cartFoot");
  if (!body) return;

  if (items.length === 0) {
    body.innerHTML = `
      <div class="cart-empty">
        <i class="fa-solid fa-bag-shopping"></i>
        <p>Tu carrito está vacío</p>
        <a href="productos.html" class="btn btn--dark" style="margin-top:1rem">Ver productos</a>
      </div>`;
    if (foot) foot.hidden = true;
    return;
  }

  body.innerHTML = items.map((i) => {
    const key = lineKey(i);
    return `
    <div class="cart-item">
      <div class="cart-item__img"><img class="img-cover" src="${i.image}"${i.fallback ? ` data-fallback="${i.fallback}"` : ""} alt="${i.name}" loading="lazy"></div>
      <div>
        <div class="cart-item__name">${i.name}</div>
        <div class="cart-item__meta">${i.color} · Talle ${i.size}</div>
        <div class="cart-item__price">${formatPrice(i.price, i.currency)}</div>
        <div class="qty" data-key="${key}">
          <button class="js-minus" aria-label="Restar">−</button>
          <span>${i.qty}</span>
          <button class="js-plus" aria-label="Sumar">+</button>
        </div>
      </div>
      <button class="cart-item__remove js-remove" data-key="${key}" aria-label="Eliminar">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>`;
  }).join("");

  if (foot) {
    foot.hidden = false;
    $("#cartSubtotal").textContent = formatPrice(subtotal(), items[0].currency);
    $("#cartInstallments").textContent =
      `6 cuotas sin interés de ${formatPrice(Math.round(subtotal() / 6), items[0].currency)}`;
  }
}

/* ---------- Abrir / cerrar ---------- */
export function openCart() {
  $("#cartDrawer")?.classList.add("is-open");
  $("#overlay")?.classList.add("is-open");
  lockScroll();
}
export function closeCart() {
  $("#cartDrawer")?.classList.remove("is-open");
  if (!$(".drawer.is-open")) { $("#overlay")?.classList.remove("is-open"); unlockScroll(); }
}

/* ---------- Init ---------- */
export function initCart() {
  updateBadge();
  render();

  // Abrir desde el header
  $("#cartBtn")?.addEventListener("click", openCart);
  $("#cartClose")?.addEventListener("click", closeCart);
  $("#overlay")?.addEventListener("click", closeCart);

  // Delegación: botón "Agregar al carrito" de las cards
  document.addEventListener("click", (e) => {
    const add = e.target.closest(".js-add");
    if (add) { e.preventDefault(); addToCart({ id: add.dataset.id }); }
  });

  // Delegación dentro del drawer (qty / remove)
  const body = $("#cartBody");
  body?.addEventListener("click", (e) => {
    const minus  = e.target.closest(".js-minus");
    const plus   = e.target.closest(".js-plus");
    const remove = e.target.closest(".js-remove");
    if (minus)  changeQty(minus.closest(".qty").dataset.key, -1);
    if (plus)   changeQty(plus.closest(".qty").dataset.key, +1);
    if (remove) removeItem(remove.dataset.key);
  });

  // Checkout a WhatsApp
  $("#checkoutBtn")?.addEventListener("click", handleCheckout);
}

async function handleCheckout() {
  if (items.length === 0) return;
  
  let phone = "543516009110"; // Fallback por defecto
  try {
    const config = await getConfig();
    if (config && config.whatsapp) {
      phone = config.whatsapp.replace(/\D/g, "");
    }
  } catch (err) {
    console.error("No se pudo cargar el WhatsApp de la configuración:", err);
  }

  // Asegura el código de país para Argentina si se ingresó sin el '54'
  if (phone.length === 10) {
    phone = "54" + phone;
  }

  let text = "Hola, me gustaría realizar la compra de los siguientes productos:\n\n";
  items.forEach(i => {
    const colorPart = i.color ? ` (${i.color}` : "";
    const sizePart = i.size ? ` / Talle ${i.size})` : "";
    const meta = (colorPart || sizePart) ? `${colorPart}${sizePart}` : "";
    text += `▪️ *${i.qty}x* ${i.name}${meta}\n   Precio: ${formatPrice(i.price, i.currency)} c/u\n\n`;
  });

  text += `💰 *TOTAL:* ${formatPrice(subtotal(), items[0].currency)}\n\n`;
  text += "Quedo a la espera para coordinar el pago y el envío. ¡Muchas gracias!";

  const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
  window.open(url, "_blank");
}
