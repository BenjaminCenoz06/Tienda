# LUMÉ · Demo de e-commerce premium

Tienda online femenina **mobile-first**, minimalista y premium. Demo funcional con datos simulados (JSON), preparada para evolucionar a un backend **PHP + MySQL**.

Inspiración de estructura: Zara · COS · Massimo Dutti · Sézane · Benka (solo estructura, identidad propia).

---

## ▶️ Cómo verlo

Necesitás un servidor local (los `fetch()` de JSON y los módulos ES no funcionan abriendo el HTML con `file://`).

**Con Node:**
```bash
node tools/dev-server.js
# luego abrí http://localhost:8765
```

**Con PHP (cuando agregues backend):**
```bash
php -S localhost:8000
```

> En Claude Code, el preview ya está configurado en `.claude/launch.json`.

---

## 🗂 Estructura

```
/index.html          Home (hero, categorías, best sellers, novedades, etc.)
/productos.html      Catálogo con filtros, orden y búsqueda
/producto.html       Detalle de producto (?id=p01)
/contacto.html       Formulario + datos + mapa
/nosotros.html       Página editorial de marca

/css
  variables.css      Design tokens (colores, tipografía, espaciado)
  base.css           Reset, tipografía, botones, utilidades, accesibilidad
  layout.css         Header, drawers (menú/carrito), hero, footer, buscador
  components.css      Cards, categorías, banners, modal, toast, PDP, filtros
  responsive.css      Overrides mobile-first (480 · 768 · 1024 · 1280)

/js
  main.js            Bootstrap compartido (carga parciales + módulos globales)
  home.js            Render de la home
  products-page.js   Lógica del catálogo
  product-page.js    Lógica del detalle
  /modules
    utils.js         Helpers, formato de precio, toast, lock scroll
    data.js          Capa de datos (hoy JSON · mañana endpoints PHP)
    components.js     Inyecta header/footer/drawers
    header.js        Sticky shrink + buscador desplegable
    menu.js          Drawer de menú mobile + acordeón
    cart.js          Carrito (estado, render, persistencia)
    wishlist.js      Favoritos (persistencia)
    search.js        Búsqueda instantánea
    products.js      Template de card + render de grids
    quickview.js     Modal de vista rápida
    sliders.js       Carruseles Swiper (idempotentes)
    animations.js    AOS + microanimación GSAP del hero

/components          Parciales HTML reutilizables (header, footer, drawers)
/data                products.json · categories.json
/tools               dev-server.js (solo desarrollo)
```

---

## 🧩 Stack

- **HTML5 · CSS3 · JavaScript ES Modules** (sin jQuery, sin build step).
- **Bootstrap 5.3** (grid + utilidades), **GSAP**, **Swiper**, **AOS**, **Font Awesome** vía CDN.
- Tipografías: **Playfair Display** (títulos) + **Poppins** (texto).

## 🎨 Identidad

Paleta y tipografía centralizadas en [`css/variables.css`](css/variables.css).
Cambiá la marca en un solo lugar: tokens `--secondary`, `--text`, fuentes, etc.

## ⚙️ Características

- Header sticky con reducción al hacer scroll.
- Menú mobile full-screen con subcategorías (acordeón).
- Hero slider (fade + swipe), carruseles de best sellers y relacionados.
- Cards con imagen al hover, badges, wishlist, vista rápida y "agregar".
- Carrito drawer con cantidades, subtotal y cuotas (persistente en `localStorage`).
- Favoritos persistentes + vista filtrada (`productos.html?wishlist=1`).
- Búsqueda instantánea mientras se escribe.
- Filtros por categoría + orden, leídos desde la URL (`?cat=`, `?q=`).
- Detalle con galería, zoom, selección de color/talle, acordeón, opiniones y relacionados.
- Accesibilidad: foco visible, `aria-*`, skip link, respeto a `prefers-reduced-motion`.

---

## 🖼️ Fotos de producto

Por defecto el sitio usa fotos de catálogo (de ejemplo). Para cargar **tus fotos reales**:

1. Guardalas en `/img` con los nombres `img/<id>-1.jpg` y `img/<id>-2.jpg` (ver [`img/LEEME.txt`](img/LEEME.txt) — incluye qué id es cada producto).
2. En [`js/config.js`](js/config.js) cambiá `IMAGE_MODE` de `"stock"` a `"local"`.

Si falta alguna foto, esa prenda muestra la de catálogo automáticamente (respaldo).

---

## 🔌 Migrar a PHP + MySQL

Toda la lectura de datos pasa por [`js/modules/data.js`](js/modules/data.js).
Para conectar el backend, reemplazá las URLs de los JSON por tus endpoints:

```js
// Antes
_products = await fetchJSON("data/products.json");
// Después
_products = await fetchJSON("/api/products.php");
```

El resto del front no necesita cambios: el contrato de datos (campos de producto y categoría) se mantiene igual.
