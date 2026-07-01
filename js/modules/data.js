/* ============================================================
   data.js · Capa de datos
   Sitio estático (Netlify): lee los JSON de /data.
   Para pasar a PHP/MySQL, reemplazar las URLs por endpoints
   (ej. "api/productos.php") — es el único cambio necesario.

   Los endpoints PHP envuelven la respuesta en { ok, data }; los
   JSON estáticos son el dato directo. fetchData() soporta ambos.
   ============================================================ */

let _products = null;
let _categories = null;
let _config = null;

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
  if (!_products) _products = await fetchData("data/products.json");
  return _products;
}

export async function getCategories() {
  if (!_categories) _categories = await fetchData("data/categories.json");
  return _categories;
}

export async function getConfig() {
  if (!_config) _config = await fetchData("data/config.json");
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
