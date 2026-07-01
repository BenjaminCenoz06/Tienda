/* ============================================================
   admin.js · Utilidades compartidas del panel
   - Sidebar colapsable
   - Helper de API (fetch + CSRF)
   - Atajos de SweetAlert2 (toast / confirmar)
   ============================================================ */
(function () {
  "use strict";

  /* ---------- Sidebar ---------- */
  const sidebar  = document.getElementById("sidebar");
  const overlay  = document.getElementById("sidebarOverlay");
  const openBtn  = document.getElementById("sidebarToggle");
  const closeBtn = document.getElementById("sidebarClose");
  const open  = () => { sidebar?.classList.add("is-open"); overlay?.classList.add("is-open"); };
  const close = () => { sidebar?.classList.remove("is-open"); overlay?.classList.remove("is-open"); };
  openBtn?.addEventListener("click", open);
  closeBtn?.addEventListener("click", close);
  overlay?.addEventListener("click", close);

  /* ---------- CSRF ---------- */
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || "";

  /* ---------- Base URL del proyecto (../ desde /admin) ---------- */
  // Las páginas viven en /admin, la API en /api → subimos un nivel
  const API = "../api";

  /* ---------- Helper de API ----------
     api.get('productos.php', {action:'list'})
     api.post('productos.php', {action:'save', nombre:'...'})           (envía CSRF)
     api.upload('imagenes.php', formData)                                (multipart) */
  const toQuery = (obj) => new URLSearchParams(obj).toString();

  async function handle(res) {
    let data;
    try { data = await res.json(); }
    catch { throw new Error("Respuesta inválida del servidor (¿PHP corriendo?)."); }
    if (!res.ok || data.ok === false) {
      throw new Error(data.msg || "Error en la solicitud.");
    }
    return data.data ?? data;
  }

  const api = {
    async get(file, params = {}) {
      const res = await fetch(`${API}/${file}?${toQuery(params)}`, { credentials: "same-origin" });
      return handle(res);
    },
    async post(file, params = {}) {
      const body = new URLSearchParams({ ...params, csrf: CSRF });
      const res = await fetch(`${API}/${file}`, {
        method: "POST", credentials: "same-origin",
        headers: { "Content-Type": "application/x-www-form-urlencoded", "X-CSRF-Token": CSRF },
        body
      });
      return handle(res);
    },
    async upload(file, formData) {
      formData.append("csrf", CSRF);
      const res = await fetch(`${API}/${file}`, {
        method: "POST", credentials: "same-origin",
        headers: { "X-CSRF-Token": CSRF },
        body: formData
      });
      return handle(res);
    }
  };

  /* ---------- SweetAlert2 atajos ---------- */
  const Toast = window.Swal ? Swal.mixin({
    toast: true, position: "bottom-end", showConfirmButton: false,
    timer: 2600, timerProgressBar: true
  }) : null;

  const ui = {
    ok:   (msg) => Toast?.fire({ icon: "success", title: msg }),
    err:  (msg) => Toast?.fire({ icon: "error", title: msg }),
    async confirm(text, confirmText = "Sí, continuar") {
      if (!window.Swal) return confirm(text);
      const r = await Swal.fire({
        title: "¿Estás seguro?", text, icon: "warning",
        showCancelButton: true, confirmButtonText: confirmText, cancelButtonText: "Cancelar",
        confirmButtonColor: "#B23A48", cancelButtonColor: "#999"
      });
      return r.isConfirmed;
    }
  };

  /* ---------- Formato ---------- */
  const money = (n) => "$" + Number(n || 0).toLocaleString("es-AR");

  /* ---------- Exponer en window ---------- */
  window.MG = { api, ui, money, CSRF };
})();
