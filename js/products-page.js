/* ============================================================
   products-page.js · productos.html
   Filtros por categoría · orden · búsqueda (?q) · favoritos (?wishlist)
   ============================================================ */
import { ready } from "./main.js";
import { $, getParam, safe } from "./modules/utils.js";
import { getProducts, getCategories } from "./modules/data.js";
import { renderGrid } from "./modules/products.js";
import { syncIcons, isWished } from "./modules/wishlist.js";

let all = [];
let state = {
  cat: getParam("cat") || "all",
  q: getParam("q") || "",
  sort: "relevance",
  wishlist: getParam("wishlist") === "1"
};

function apply() {
  let list = [...all];

  if (state.wishlist) list = list.filter((p) => isWished(p.id));
  if (state.cat !== "all") list = list.filter((p) => p.category === state.cat);
  if (state.q) {
    const q = state.q.toLowerCase();
    list = list.filter((p) =>
      p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q));
  }

  switch (state.sort) {
    case "price-asc":  list.sort((a, b) => a.price - b.price); break;
    case "price-desc": list.sort((a, b) => b.price - a.price); break;
    case "rating":     list.sort((a, b) => b.rating - a.rating); break;
    case "new":        list.sort((a, b) => (b.badge === "new") - (a.badge === "new")); break;
  }

  renderGrid($("#shopGrid"), list);
  $("#resultCount").textContent =
    `${list.length} ${list.length === 1 ? "producto" : "productos"}`;
  syncIcons();
}

async function buildChips() {
  const cats = await getCategories();
  const bar = $("#filterChips");
  const chips = [{ slug: "all", name: "Todo" }, ...cats];
  bar.innerHTML = chips.map((c) =>
    `<button class="chip ${state.cat === c.slug ? "is-active" : ""}" data-cat="${c.slug}">${c.name}</button>`
  ).join("");

  bar.addEventListener("click", (e) => {
    const chip = e.target.closest(".chip");
    if (!chip) return;
    state.cat = chip.dataset.cat;
    state.wishlist = false;
    bar.querySelectorAll(".chip").forEach((c) => c.classList.remove("is-active"));
    chip.classList.add("is-active");
    history.replaceState(null, "", state.cat === "all" ? "productos.html" : `productos.html?cat=${state.cat}`);
    apply();
  });
}

function setHeading() {
  const titles = {
    vestidos: "Vestidos", sweaters: "Sweaters", abrigos: "Abrigos",
    jeans: "Jeans", pantalones: "Pantalones", remeras: "Remeras", accesorios: "Accesorios"
  };
  let title = "Toda la colección";
  if (state.wishlist) title = "Tus favoritos";
  else if (state.q) title = `Resultados: “${state.q}”`;
  else if (state.cat !== "all") title = titles[state.cat] || "Colección";
  $("#shopTitle").textContent = title;
}

(async () => {
  await ready;
  all = await getProducts();
  await buildChips();
  setHeading();

  $("#sortSelect")?.addEventListener("change", (e) => { state.sort = e.target.value; apply(); });

  apply();
  if (typeof AOS !== "undefined") AOS.refreshHard?.();
})();
