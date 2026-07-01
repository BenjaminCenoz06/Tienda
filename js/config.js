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
