/* clientes.js · Listado y detalle de clientes */
(function () {
  const { api, ui, money } = window.MG;
  const modal = new bootstrap.Modal(document.getElementById("modalCliente"));
  let dt;

  async function load() {
    let rows;
    try { rows = await api.get("clientes.php", { action: "list" }); }
    catch (e) { return ui.err(e.message); }
    document.querySelector("#tblClientes tbody").innerHTML = rows.map(c => `
      <tr>
        <td><strong>${c.nombre}</strong></td>
        <td class="muted">${c.email}</td>
        <td>${c.telefono || "—"}</td>
        <td>${c.ciudad || "—"}</td>
        <td>${c.pedidos}</td>
        <td>${money(c.gastado)}</td>
        <td><button class="btn-icon js-ver" data-id="${c.id}"><i class="fa-solid fa-eye"></i></button></td>
      </tr>`).join("");
    if (dt) dt.destroy();
    dt = new DataTable("#tblClientes", { pageLength: 25,
      columnDefs: [{ orderable: false, targets: [6] }],
      language: { url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json" } });
    document.getElementById("searchClientes").addEventListener("input", function () { dt.search(this.value).draw(); });
  }
  load();

  document.querySelector("#tblClientes tbody").addEventListener("click", async (e) => {
    const ver = e.target.closest(".js-ver"); if (!ver) return;
    try {
      const c = await api.get("clientes.php", { action: "pedidos", id: ver.dataset.id });
      document.getElementById("clienteBody").innerHTML = `
        <h4>${c.nombre}</h4>
        <p class="muted">${c.email} · ${c.telefono || "sin teléfono"}</p>
        <p><strong>Dirección:</strong> ${[c.direccion, c.ciudad].filter(Boolean).join(", ") || "—"}</p>
        <h5 class="mt">Pedidos</h5>
        ${c.pedidos.length ? `<table class="table"><tbody>${c.pedidos.map(o =>
          `<tr><td>${o.codigo}</td><td><span class="estado estado-${o.estado}">${o.estado}</span></td>
           <td class="text-end">${money(o.total)}</td></tr>`).join("")}</tbody></table>`
          : '<p class="muted">Sin pedidos.</p>'}`;
      modal.show();
    } catch (er) { ui.err(er.message); }
  });
})();
