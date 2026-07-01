/* configuracion.js · Gestión de variables globales de la tienda */
(async function () {
  "use strict";
  const { api, ui } = window.MG;
  const form = document.getElementById("formConfig");
  if (!form) return;

  // 1) Cargar configuraciones actuales
  try {
    const config = await api.get("configuracion.php", { action: "get_all" });
    for (const key in config) {
      if (form[key] !== undefined) {
        form[key].value = config[key] ?? "";
      }
    }
  } catch (e) {
    ui.err("No se pudo cargar la configuración: " + e.message);
  }

  // 2) Guardar cambios al enviar formulario
  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    const data = Object.fromEntries(fd.entries());
    data.action = "save";

    try {
      await api.post("configuracion.php", data);
      ui.ok("Configuración guardada correctamente.");
    } catch (err) {
      ui.err(err.message);
    }
  });
})();
