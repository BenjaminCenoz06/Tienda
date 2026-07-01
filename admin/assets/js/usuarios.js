/* usuarios.js · CRUD de usuarios del panel */
(function () {
  const { api, ui } = window.MG;
  const modalEl = document.getElementById("modalUser");
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById("formUser");
  let dt;

  async function load() {
    let rows;
    try { rows = await api.get("usuarios.php", { action: "list" }); }
    catch (e) { return ui.err(e.message); }
    document.querySelector("#tblUsuarios tbody").innerHTML = rows.map(u => `
      <tr>
        <td><strong>${u.nombre}</strong></td>
        <td class="muted">${u.email}</td>
        <td>${u.rol === "admin" ? '<span class="pill">Administrador</span>' : "Empleado"}</td>
        <td>${+u.activo ? '<span class="badge-soft badge-ok">Activo</span>' : '<span class="badge-soft badge-draft">Inactivo</span>'}</td>
        <td class="muted">${(u.creado_en || "").slice(0, 10)}</td>
        <td><div class="flex gap">
          <button class="btn-icon js-edit" data-u='${encodeURIComponent(JSON.stringify(u))}'><i class="fa-solid fa-pen"></i></button>
          <button class="btn-icon js-del" data-id="${u.id}" data-name="${u.nombre}"><i class="fa-solid fa-trash"></i></button>
        </div></td>
      </tr>`).join("");
    if (dt) dt.destroy();
    dt = new DataTable("#tblUsuarios", { pageLength: 25,
      columnDefs: [{ orderable: false, targets: [5] }],
      language: { url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json" } });
  }
  load();

  document.getElementById("btnNuevo").addEventListener("click", () => {
    form.reset(); form.id.value = ""; form.activo.checked = true;
    modalEl.querySelector(".modal-title").textContent = "Nuevo usuario"; modal.show();
  });

  document.querySelector("#tblUsuarios tbody").addEventListener("click", async (e) => {
    const edit = e.target.closest(".js-edit"); const del = e.target.closest(".js-del");
    if (edit) {
      const u = JSON.parse(decodeURIComponent(edit.dataset.u));
      form.reset();
      form.id.value = u.id; form.nombre.value = u.nombre; form.email.value = u.email;
      form.rol.value = u.rol; form.activo.checked = !!+u.activo; form.password.value = "";
      modalEl.querySelector(".modal-title").textContent = "Editar usuario"; modal.show();
    }
    if (del) {
      if (!(await ui.confirm(`¿Eliminar al usuario "${del.dataset.name}"?`, "Sí, eliminar"))) return;
      try { await api.post("usuarios.php", { action: "delete", id: del.dataset.id }); ui.ok("Usuario eliminado"); load(); }
      catch (er) { ui.err(er.message); }
    }
  });

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form).entries());
    data.action = "save"; data.activo = form.activo.checked ? 1 : 0;
    try { await api.post("usuarios.php", data); ui.ok("Usuario guardado"); modal.hide(); load(); }
    catch (er) { ui.err(er.message); }
  });
})();
