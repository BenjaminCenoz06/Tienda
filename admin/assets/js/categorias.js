/* categorias.js · CRUD de categorías con modal */
(function () {
  const { api, ui } = window.MG;
  const modalEl = document.getElementById("modalCat");
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById("formCat");
  let dt;

  async function load() {
    let rows;
    try { rows = await api.get("categorias.php", { action: "list_admin" }); }
    catch (e) { return ui.err(e.message); }

    const html = rows.map(c => `
      <tr>
        <td>${c.imagen ? `<img class="cell-img" src="${c.imagen}">` : "—"}</td>
        <td><strong>${c.nombre}</strong></td>
        <td class="muted">${c.slug}</td>
        <td>${c.tagline || "—"}</td>
        <td>${c.productos}</td>
        <td>${c.orden}</td>
        <td>${+c.activo ? '<span class="badge-soft badge-ok">Activa</span>' : '<span class="badge-soft badge-draft">Oculta</span>'}</td>
        <td><div class="flex gap">
          <button class="btn-icon js-edit" data-c='${JSON.stringify(c)}'><i class="fa-solid fa-pen"></i></button>
          <button class="btn-icon js-del" data-id="${c.id}" data-name="${c.nombre}"><i class="fa-solid fa-trash"></i></button>
        </div></td>
      </tr>`).join("");
    document.querySelector("#tblCategorias tbody").innerHTML = html;

    if (dt) dt.destroy();
    dt = new DataTable("#tblCategorias", {
      pageLength: 25, order: [[5, "asc"]],
      columnDefs: [{ orderable: false, targets: [0, 7] }],
      language: { url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json" }
    });
  }
  load();

  document.getElementById("btnNueva").addEventListener("click", () => {
    form.reset(); form.id.value = ""; form.activo.checked = true;
    modalEl.querySelector(".modal-title").textContent = "Nueva categoría";
    modal.show();
  });

  document.querySelector("#tblCategorias tbody").addEventListener("click", async (e) => {
    const edit = e.target.closest(".js-edit");
    const del = e.target.closest(".js-del");
    if (edit) {
      const c = JSON.parse(edit.dataset.c);
      form.reset();
      ["id","nombre","slug","tagline","icono","imagen","descripcion","orden"].forEach(k => { if (form[k]) form[k].value = c[k] ?? ""; });
      form.activo.checked = !!+c.activo;
      modalEl.querySelector(".modal-title").textContent = "Editar categoría";
      modal.show();
    }
    if (del) {
      if (!(await ui.confirm(`¿Eliminar la categoría "${del.dataset.name}"? Los productos quedarán sin categoría.`, "Sí, eliminar"))) return;
      try { await api.post("categorias.php", { action: "delete", id: del.dataset.id }); ui.ok("Categoría eliminada"); load(); }
      catch (er) { ui.err(er.message); }
    }
  });

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form).entries());
    data.action = "save";
    data.activo = form.activo.checked ? 1 : 0;
    try { await api.post("categorias.php", data); ui.ok("Categoría guardada"); modal.hide(); load(); }
    catch (er) { ui.err(er.message); }
  });
})();
