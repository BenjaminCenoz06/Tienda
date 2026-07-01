/* ============================================================
   config.js · Configuración editable del sitio
   ============================================================ */

/*
  MODO DE IMÁGENES DE PRODUCTO
  ----------------------------
  "stock" → usa las fotos de catálogo (las de ejemplo). [POR DEFECTO]
  "local" → usa TUS fotos guardadas en la carpeta /img
            con los nombres:  img/<id>-1.jpg  (principal)
                              img/<id>-2.jpg  (segunda / hover)
            Si falta alguna, cae automáticamente a la foto de catálogo.

  👉 Cuando subas tus fotos a /img, cambiá esta palabra a "local".
*/
export const IMAGE_MODE = "stock";

/*
  ORIGEN DE LOS DATOS (API_BASE)
  ------------------------------
  ""  (vacío)  → usa los JSON estáticos de /data (la tienda funciona sola,
                 sin backend). Ideal para el deploy solo-Netlify.

  URL del hosting PHP → la tienda lee los datos EN VIVO desde el panel admin.
       Ej: "https://mariagracia.infinityfreeapp.com"
       (sin barra final). Con esto, lo que cargues en el /admin aparece
       automáticamente en la tienda.

  👉 Cuando tengas el hosting PHP funcionando, pegá acá su URL y hacé push:
     Netlify redeploya y la tienda queda conectada al admin.
*/
export const API_BASE = "";
