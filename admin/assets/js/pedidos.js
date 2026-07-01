/* pedidos.js · Listado, cambio de estado y detalle */
(function () {
  const { api, ui, money } = window.MG;
  const ESTADOS = ["pendiente","pagado","preparando","enviado","entregado","cancelado"];
  const modalEl = document.getElementById("modalPedido");
  const modal = new bootstrap.Modal(modalEl);
  let dt;

  const selectEstado = (id, estado) =>
    `<select class="js-estado estado estado-${estado}" data-id="${id}" style="border:none;cursor:pointer">
       ${ESTADOS.map(s => `<option value="${s}" ${s === estado ? "selected" : ""}>${s}</option>`).join("")}
     </select>`;

  async function load() {
    let rows;
    try { rows = await api.get("pedidos.php", { action: "list" }); }
    catch (e) { return ui.err(e.message); }
    document.querySelector("#tblPedidos tbody").innerHTML = rows.map(o => `
      <tr>
        <td><strong>${o.codigo}</strong></td>
        <td>${o.cliente || "—"}<br><span class="muted" style="font-size:.75rem">${o.cliente_email || ""}</span></td>
        <td>${money(o.total)}</td>
        <td>${o.metodo_pago || "—"}</td>
        <td>${selectEstado(o.id, o.estado)}</td>
        <td class="muted">${(o.creado_en || "").slice(0, 16)}</td>
        <td><button class="btn-icon js-ver" data-id="${o.id}"><i class="fa-solid fa-eye"></i></button></td>
      </tr>`).join("");
    if (dt) dt.destroy();
    dt = new DataTable("#tblPedidos", { pageLength: 25, order: [[5, "desc"]],
      columnDefs: [{ orderable: false, targets: [4, 6] }],
      language: { url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json" } });
    document.getElementById("searchPedidos").addEventListener("input", function () { dt.search(this.value).draw(); });
  }
  load();

  document.querySelector("#tblPedidos tbody").addEventListener("change", async (e) => {
    const sel = e.target.closest(".js-estado"); if (!sel) return;
    try {
      await api.post("pedidos.php", { action: "estado", id: sel.dataset.id, estado: sel.value });
      sel.className = "js-estado estado estado-" + sel.value;
      ui.ok("Estado actualizado");
    } catch (er) { ui.err(er.message); }
  });

  document.querySelector("#tblPedidos tbody").addEventListener("click", async (e) => {
    const ver = e.target.closest(".js-ver"); if (!ver) return;
    try {
      const o = await api.get("pedidos.php", { action: "detalle", id: ver.dataset.id });
      document.getElementById("pedidoBody").innerHTML = `
        <p><strong>Código:</strong> ${o.codigo} · <span class="estado estado-${o.estado}">${o.estado}</span></p>
        <p><strong>Método de pago:</strong> ${o.metodo_pago || "—"}</p>
        <table class="table mt"><thead><tr><th>Producto</th><th>Color/Talle</th><th>Precio</th><th>Cant.</th></tr></thead>
          <tbody>${o.items.map(i => `<tr><td>${i.nombre_producto}</td>
            <td class="muted">${[i.color, i.talle].filter(Boolean).join(" · ") || "—"}</td>
            <td>${money(i.precio)}</td><td>${i.cantidad}</td></tr>`).join("")}</tbody></table>
        <p class="text-end mt"><strong>Total: ${money(o.total)}</strong></p>`;
      modal.show();
    } catch (er) { ui.err(er.message); }
  });
})();
