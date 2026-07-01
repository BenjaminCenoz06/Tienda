/* ============================================================
   main.js · Bootstrap compartido por TODAS las páginas
   Carga los parciales y arranca los módulos globales.
   Exporta `ready` (promesa) para que cada página espere antes
   de renderizar su contenido específico.
   ============================================================ */
import { safe } from "./modules/utils.js";
import { loadComponents } from "./modules/components.js";
import { initHeader } from "./modules/header.js";
import { initMenu } from "./modules/menu.js";
import { initCart } from "./modules/cart.js";
import { initWishlist } from "./modules/wishlist.js";
import { initSearch } from "./modules/search.js";
import { initSliders } from "./modules/sliders.js";
import { initAnimations } from "./modules/animations.js";
import { initQuickView } from "./modules/quickview.js";

/* Respaldo global de imágenes: si una foto local (/img) no existe,
   se reemplaza automáticamente por la de catálogo (data-fallback).
   Se registra en fase de captura porque el evento "error" no burbujea. */
document.addEventListener("error", (e) => {
  const t = e.target;
  if (t && t.tagName === "IMG" && t.dataset.fallback) {
    t.src = t.dataset.fallback;
    t.removeAttribute("data-fallback");
  }
}, true);

export const ready = (async () => {
  // 1) Inyectar header / drawers / footer (deben existir antes de enlazar eventos)
  await loadComponents();

  // 2) Iniciar módulos globales — cada uno aislado con safe()
  safe(initHeader, "initHeader");
  await safe(initMenu, "initMenu");   // async: construye el menú desde JSON
  safe(initCart, "initCart");
  safe(initWishlist, "initWishlist");
  safe(initSearch, "initSearch");
  safe(initQuickView, "initQuickView");
})();

// Sliders y animaciones se inician una vez que el DOM de la página está listo
// (los grids de cada página ya se renderizaron desde su propio módulo).
window.addEventListener("load", () => {
  safe(initSliders, "initSliders");
  safe(initAnimations, "initAnimations");
});
