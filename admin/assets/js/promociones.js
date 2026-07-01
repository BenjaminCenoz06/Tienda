/* promociones.js · CRUD de promociones */
(function () {
  const { api, ui, money } = window.MG;
  const modalEl = document.getElementById("modalPromo");
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById("formPromo");
  let dt;

  const valorTxt = (p) => p.tipo === "monto" ? money(p.valor) : (+p.valor) + "%";

  async function load() {
    let rows;
    try { rows = await api.get("promociones.php", { action: "list_admin" }); }
    catch (e) { return ui.err(e.message); }
    document.querySelector("#tblPromos tbody").innerHTML = rows.map(p => `
      <tr>
        <td><strong>${p.nombre}</strong></td>
        <td>${p.tipo === "monto" ? "Monto" : "Porcentaje"}</td>
        <td>${valorTxt(p)}</td>
        <td>${p.alcance}${p.categoria ? " · " + p.categoria : ""}</td>
        <td class="muted">${p.fecha_inicio || "—"}</td>
        <td class="muted">${p.fecha_fin || "—"}</td>
        <td>${+p.activo ? '<span class="badge-soft badge-ok">Activa</span>' : '<span class="badge-soft badge-draft">Inactiva</span>'}</td>
        <td><div class="flex gap">
          <button class="btn-icon js-edit" data-p='${encodeURIComponent(JSON.stringify(p))}'><i class="fa-solid fa-pen"></i></button>
          <button class="btn-icon js-del" data-id="${p.id}"><i class="fa-solid fa-trash"></i></button>
        </div></td>
      </tr>`).join("");
    if (dt) dt.destroy();
    dt = new DataTable("#tblPromos", { pageLength: 25,
      columnDefs: [{ orderable: false, targets: [7] }],
      language: { url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json" } });
  }
  load();

  document.getElementById("btnNueva").addEventListener("click", () => {
    form.reset(); form.id.value = ""; form.activo.checked = true;
    modalEl.querySelector(".modal-title").textContent = "Nueva promoción"; modal.show();
  });

  document.querySelector("#tblPromos tbody").addEventListener("click", async (e) => {
    const edit = e.target.closest(".js-edit"); const del = e.target.closest(".js-del");
    if (edit) {
      const p = JSON.parse(decodeURIComponent(edit.dataset.p));
      form.reset();
      ["id","nombre","tipo","valor","alcance","categoria_id","fecha_inicio","fecha_fin"].forEach(k => { if (form[k]) form[k].value = p[k] ?? ""; });
      form.activo.checked = !!+p.activo;
      if (form.productos_text) form.productos_text.value = p.productos_ids ?? "";
      modalEl.querySelector(".modal-title").textContent = "Editar promoción"; modal.show();
    }
    if (del) {
      if (!(await ui.confirm("¿Eliminar esta promoción?", "Sí, eliminar"))) return;
      try { await api.post("promociones.php", { action: "delete", id: del.dataset.id }); ui.ok("Promoción eliminada"); load(); }
      catch (er) { ui.err(er.message); }
    }
  });

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form).entries());
    data.action = "save"; data.activo = form.activo.checked ? 1 : 0;
    data.productos = JSON.stringify((data.productos_text || "").split(",").map(s => +s.trim()).filter(Boolean));
    try { await api.post("promociones.php", data); ui.ok("Promoción guardada"); modal.hide(); load(); }
    catch (er) { ui.err(er.message); }
  });
})();
