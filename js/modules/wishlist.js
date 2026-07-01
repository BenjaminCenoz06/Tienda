/* ============================================================
   wishlist.js · Lista de favoritos (persistente en localStorage)
   ============================================================ */
import { $, $$, store, toast } from "./utils.js";

const KEY = "lume_wishlist";
let ids = new Set(store.get(KEY, []));

export const isWished = (id) => ids.has(id);

function persist() { store.set(KEY, [...ids]); updateBadge(); }

function updateBadge() {
  const badge = $("#wishCount");
  if (!badge) return;
  badge.textContent = ids.size;
  badge.classList.toggle("is-active", ids.size > 0);
}

export function toggleWish(id) {
  if (ids.has(id)) { ids.delete(id); toast("Quitado de favoritos", "fa-heart-crack"); }
  else { ids.add(id); toast("Agregado a favoritos", "fa-heart"); }
  persist();
  syncIcons();
}

// Refleja el estado en todos los botones de corazón visibles
export function syncIcons() {
  $$(".js-wish").forEach((btn) => {
    const on = ids.has(btn.dataset.id);
    btn.classList.toggle("is-active", on);
    const icon = btn.querySelector("i");
    if (icon) icon.className = on ? "fa-solid fa-heart" : "fa-regular fa-heart";
  });
}

export function initWishlist() {
  updateBadge();
  // Delegación: cualquier .js-wish en la página
  document.addEventListener("click", (e) => {
    const btn = e.target.closest(".js-wish");
    if (!btn) return;
    e.preventDefault();
    toggleWish(btn.dataset.id);
  });
}
