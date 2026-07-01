/* ============================================================
   data.js · Capa de datos
   ▸ Si API_BASE está vacío  → lee los JSON estáticos de /data
     (la tienda funciona sola, sin backend — deploy solo-Netlify).
   ▸ Si API_BASE tiene URL   → lee los endpoints PHP en vivo, así
     lo que se carga en el /admin aparece en la tienda.

   Los endpoints PHP envuelven la respuesta en { ok, data }; los
   JSON estáticos son el dato directo. fetchData() soporta ambos.
   ============================================================ */
import { API_BASE } from "../config.js";

let _products = null;
let _categories = null;
let _config = null;

/* Devuelve la URL de datos según haya backend PHP o no. */
function src(phpEndpoint, staticFile) {
  return API_BASE ? `${API_BASE}/${phpEndpoint}` : staticFile;
}

async function fetchData(url) {
  const res = await fetch(url);
  if (!res.ok) throw new Error(`No se pudo cargar ${url} (${res.status})`);
  const json = await res.json();
  // Compatibilidad con endpoints PHP que devuelven { ok, data }
  if (json && typeof json === "object" && !Array.isArray(json) && "ok" in json) {
    if (!json.ok) throw new Error(json.msg || `Error en ${url}`);
    return json.data;
  }
  return json;
}

export async function getProducts() {
  if (!_products) _products = await fetchData(src("api/productos.php", "data/products.json"));
  return _products;
}

export async function getCategories() {
  if (!_categories) _categories = await fetchData(src("api/categorias.php", "data/categories.json"));
  return _categories;
}

export async function getConfig() {
  if (!_config) _config = await fetchData(src("api/configuracion.php", "data/config.json"));
  return _config;
}

export async function getProductById(id) {
  const list = await getProducts();
  return list.find((p) => p.id === id) || null;
}

export async function getByCategory(slug) {
  const list = await getProducts();
  return slug === "all" ? list : list.filter((p) => p.category === slug);
}
