/* dashboard.js · Carga estadísticas, gráficos y actividad reciente */
(async function () {
  const { api, ui, money } = window.MG;

  let d;
  try { d = await api.get("dashboard.php"); }
  catch (e) { ui.err(e.message); return; }

  /* ---------- Cards ---------- */
  const c = d.cards;
  const cards = [
    { v: c.productos,          l: "Productos",          i: "fa-box-open",      cls: "" },
    { v: c.categorias,         l: "Categorías",         i: "fa-tags",          cls: "" },
    { v: c.pedidos,            l: "Pedidos",            i: "fa-bag-shopping",  cls: "" },
    { v: c.clientes,           l: "Clientes",           i: "fa-users",         cls: "" },
    { v: money(c.ingresos),    l: "Ventas totales",     i: "fa-sack-dollar",   cls: "stat--ok" },
    { v: money(c.ingresos_mes),l: "Ingresos del mes",   i: "fa-arrow-trend-up",cls: "stat--ok" },
    { v: c.pedidos_pendientes, l: "Pedidos pendientes", i: "fa-clock",         cls: "stat--warn" },
    { v: c.sin_stock,          l: "Sin stock",          i: "fa-triangle-exclamation", cls: "stat--danger" },
    { v: c.en_oferta,          l: "En oferta",          i: "fa-percent",       cls: "stat--warn" },
    { v: c.productos_activos,  l: "Productos activos",  i: "fa-circle-check",  cls: "stat--ok" },
  ];
  document.getElementById("statGrid").innerHTML = cards.map(s => `
    <div class="stat ${s.cls}">
      <div class="stat__icon"><i class="fa-solid ${s.i}"></i></div>
      <div class="stat__value">${s.v}</div>
      <div class="stat__label">${s.l}</div>
    </div>`).join("");

  const gold = "#BFA58A", goldDark = "#A78E75";

  /* ---------- Gráfico ingresos ---------- */
  const ing = d.ingresos || [];
  new Chart(document.getElementById("chartIngresos"), {
    type: "line",
    data: {
      labels: ing.map(r => r.mes),
      datasets: [{
        label: "Ingresos", data: ing.map(r => +r.total),
        borderColor: goldDark, backgroundColor: "rgba(191,165,138,.15)",
        fill: true, tension: .35, pointBackgroundColor: goldDark
      }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });

  /* ---------- Gráfico categorías ---------- */
  const pc = d.porCategoria || [];
  new Chart(document.getElementById("chartCategorias"), {
    type: "doughnut",
    data: {
      labels: pc.map(r => r.nombre),
      datasets: [{ data: pc.map(r => +r.total),
        backgroundColor: ["#BFA58A","#A78E75","#D8C7AE","#8C8C8C","#C9B79C","#6E5b46","#EDE6D8"] }]
    },
    options: { plugins: { legend: { position: "bottom" } } }
  });

  /* ---------- Tablas recientes ---------- */
  document.querySelector("#tblUltimosProductos tbody").innerHTML =
    (d.ultimosProductos || []).map(p => `
      <tr><td><a href="producto-editar.php?id=${p.id}">${p.nombre}</a></td>
          <td class="text-end">${money(p.precio)}</td></tr>`).join("") ||
    `<tr><td class="muted">Sin productos</td></tr>`;

  document.querySelector("#tblUltimosPedidos tbody").innerHTML =
    (d.ultimosPedidos || []).map(o => `
      <tr><td>${o.codigo}</td><td>${o.cliente || "—"}</td>
          <td><span class="estado estado-${o.estado}">${o.estado}</span></td>
          <td class="text-end">${money(o.total)}</td></tr>`).join("") ||
    `<tr><td class="muted">Sin pedidos</td></tr>`;
})();
