/* banners.js · CRUD de banners con subida de imagen */
(function () {
  const { api, ui } = window.MG;
  const modalEl = document.getElementById("modalBanner");
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById("formBanner");
  const preview = document.getElementById("bPreview");
  let dt;

  async function load() {
    let rows;
    try { rows = await api.get("banners.php", { action: "list_admin" }); }
    catch (e) { return ui.err(e.message); }
    document.querySelector("#tblBanners tbody").innerHTML = rows.map(b => `
      <tr>
        <td>${b.imagen ? `<img class="cell-img" style="width:80px;height:48px" src="${b.imagen}">` : "—"}</td>
        <td><strong>${b.titulo || "—"}</strong></td>
        <td class="muted">${b.subtitulo || "—"}</td>
        <td>${b.texto_boton || "—"}</td>
        <td>${b.orden}</td>
        <td>${+b.activo ? '<span class="badge-soft badge-ok">Activo</span>' : '<span class="badge-soft badge-draft">Inactivo</span>'}</td>
        <td><div class="flex gap">
          <button class="btn-icon js-edit" data-b='${encodeURIComponent(JSON.stringify(b))}'><i class="fa-solid fa-pen"></i></button>
          <button class="btn-icon js-del" data-id="${b.id}"><i class="fa-solid fa-trash"></i></button>
        </div></td>
      </tr>`).join("");
    if (dt) dt.destroy();
    dt = new DataTable("#tblBanners", { pageLength: 25, order: [[4, "asc"]],
      columnDefs: [{ orderable: false, targets: [0, 6] }],
      language: { url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json" } });
  }
  load();

  function showPreview(url) { if (url) { preview.src = url; preview.style.display = "block"; } else preview.style.display = "none"; }

  document.getElementById("btnNuevo").addEventListener("click", () => {
    form.reset(); form.id.value = ""; form.activo.checked = true; showPreview("");
    modalEl.querySelector(".modal-title").textContent = "Nuevo banner"; modal.show();
  });

  // Subir archivo → setea la URL
  document.getElementById("bFile").addEventListener("change", async (e) => {
    if (!e.target.files[0]) return;
    const fd = new FormData(); fd.append("imagen", e.target.files[0]); fd.append("folder", "banners");
    try { const r = await api.upload("upload.php", fd); form.imagen.value = r.url; showPreview(r.url); ui.ok("Imagen subida"); }
    catch (er) { ui.err(er.message); }
  });
  form.imagen.addEventListener("input", () => showPreview(form.imagen.value));

  document.querySelector("#tblBanners tbody").addEventListener("click", async (e) => {
    const edit = e.target.closest(".js-edit"); const del = e.target.closest(".js-del");
    if (edit) {
      const b = JSON.parse(decodeURIComponent(edit.dataset.b));
      form.reset();
      ["id","titulo","subtitulo","texto_boton","link","imagen","orden","fecha_inicio","fecha_fin"].forEach(k => { if (form[k]) form[k].value = b[k] ?? ""; });
      form.activo.checked = !!+b.activo; showPreview(b.imagen);
      modalEl.querySelector(".modal-title").textContent = "Editar banner"; modal.show();
    }
    if (del) {
      if (!(await ui.confirm("¿Eliminar este banner?", "Sí, eliminar"))) return;
      try { await api.post("banners.php", { action: "delete", id: del.dataset.id }); ui.ok("Banner eliminado"); load(); }
      catch (er) { ui.err(er.message); }
    }
  });

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form).entries());
    data.action = "save"; data.activo = form.activo.checked ? 1 : 0;
    try { await api.post("banners.php", data); ui.ok("Banner guardado"); modal.hide(); load(); }
    catch (er) { ui.err(er.message); }
  });
})();
