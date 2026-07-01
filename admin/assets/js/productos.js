/* productos.js · Tabla de productos con DataTables + búsqueda instantánea + acciones */
(async function () {
  const { api, ui, money } = window.MG;

  let rows;
  try { rows = await api.get("productos.php", { action: "list_admin" }); }
  catch (e) { ui.err(e.message); return; }

  const estadoBadge = (e) => ({
    activo:   '<span class="badge-soft badge-ok">Activo</span>',
    inactivo: '<span class="badge-soft badge-off">Inactivo</span>',
    borrador: '<span class="badge-soft badge-draft">Borrador</span>',
  }[e] || e);

  const tbody = document.querySelector("#tblProductos tbody");
  tbody.innerHTML = rows.map(p => {
    const off = p.precio_anterior ? Math.round((1 - p.precio / p.precio_anterior) * 100) : 0;
    const img = p.imagen || "https://placehold.co/60x80?text=—";
    const stock = +p.stock === 0
      ? '<span class="badge-soft badge-stock0">0</span>'
      : p.stock;
    // columna oculta extra para búsqueda (descripción + colores)
    const searchBlob = `${p.descripcion || ""} ${p.colores_txt || ""}`;
    return `
    <tr>
      <td><img class="cell-img" src="${img}" alt="" loading="lazy"></td>
      <td><strong>${p.nombre}</strong>${off ? ` <span class="pill">-${off}%</span>` : ""}</td>
      <td>${p.sku}</td>
      <td>${p.categoria || "—"}</td>
      <td>${p.marca || "—"}</td>
      <td>${money(p.precio)}</td>
      <td class="muted">${p.precio_anterior ? money(p.precio_anterior) : "—"}</td>
      <td>${stock}</td>
      <td>${estadoBadge(p.estado)}</td>
      <td class="muted">${(p.creado_en || "").slice(0, 10)}</td>
      <td>
        <div class="flex gap">
          <a class="btn-icon" title="Editar" href="producto-editar.php?id=${p.id}"><i class="fa-solid fa-pen"></i></a>
          <button class="btn-icon js-dup" title="Duplicar" data-id="${p.id}"><i class="fa-solid fa-copy"></i></button>
          <a class="btn-icon" title="Vista previa" target="_blank" href="../producto.html?id=p${p.id}"><i class="fa-solid fa-eye"></i></a>
          <button class="btn-icon js-del" title="Eliminar" data-id="${p.id}" data-name="${p.nombre}"><i class="fa-solid fa-trash"></i></button>
        </div>
      </td>
      <td class="d-none">${searchBlob}</td>
    </tr>`;
  }).join("");

  /* ---------- DataTables ---------- */
  const dt = new DataTable("#tblProductos", {
    pageLength: 10,
    order: [[9, "desc"]],
    columnDefs: [{ orderable: false, targets: [0, 10, 11] }, { visible: false, targets: 11 }],
    language: { url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json" }
  });

  /* ---------- Búsqueda instantánea (cubre columna oculta) ---------- */
  document.getElementById("searchProductos").addEventListener("input", function () {
    dt.search(this.value).draw();
  });

  /* ---------- Acciones (delegación) ---------- */
  document.querySelector("#tblProductos tbody").addEventListener("click", async (ev) => {
    const dup = ev.target.closest(".js-dup");
    const del = ev.target.closest(".js-del");

    if (dup) {
      try { const r = await api.post("productos.php", { action: "duplicate", id: dup.dataset.id });
        ui.ok("Producto duplicado"); location.href = "producto-editar.php?id=" + r.id;
      } catch (e) { ui.err(e.message); }
    }

    if (del) {
      if (!(await ui.confirm(`Vas a eliminar "${del.dataset.name}". Esta acción no se puede deshacer.`, "Sí, eliminar"))) return;
      try { await api.post("productos.php", { action: "delete", id: del.dataset.id });
        ui.ok("Producto eliminado");
        dt.row(del.closest("tr")).remove().draw();
      } catch (e) { ui.err(e.message); }
    }
  });
})();
