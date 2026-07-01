/* producto-form.js · Guardar producto + gestor de imágenes (drag&drop) */
(function () {
  const { api, ui } = window.MG;
  const form = document.getElementById("formProducto");
  if (!form) return;

  /* ---------- Colores ---------- */
  const coloresList = document.getElementById("coloresList");
  function addColorRow(nombre = "", hex = "#BFA58A") {
    const row = document.createElement("div");
    row.className = "flex gap items-center mb color-row";
    row.innerHTML = `
      <input type="color" value="${hex}" class="c-hex" style="width:46px;height:40px;padding:2px;border:1px solid var(--line);border-radius:8px">
      <input type="text" value="${nombre}" class="c-name" placeholder="Nombre del color" style="flex:1;padding:.6rem .8rem;border:1px solid var(--line);border-radius:8px">
      <button type="button" class="btn-icon c-del"><i class="fa-solid fa-xmark"></i></button>`;
    row.querySelector(".c-del").addEventListener("click", () => row.remove());
    coloresList.appendChild(row);
  }
  (window.__COLORES__ || []).forEach(c => addColorRow(c.nombre || c.name, c.hex));
  document.getElementById("addColor").addEventListener("click", () => addColorRow());

  /* ---------- Talles ---------- */
  document.getElementById("tallesText").value = (window.__TALLES__ || []).join(", ");

  /* ---------- Guardar ---------- */
  form.addEventListener("submit", async (ev) => {
    ev.preventDefault();
    const fd = new FormData(form);
    const data = Object.fromEntries(fd.entries());
    data.action = "save";
    data.id = form.dataset.id || 0;
    // switches → 0/1
    ["nuevo", "best_seller", "oferta", "destacado"].forEach(k => data[k] = form.querySelector(`[name="${k}"]`).checked ? 1 : 0);
    // colores
    const colores = [...coloresList.querySelectorAll(".color-row")].map(r => ({
      nombre: r.querySelector(".c-name").value.trim(),
      hex: r.querySelector(".c-hex").value
    })).filter(c => c.nombre);
    data.colores = JSON.stringify(colores);
    // talles
    data.talles = JSON.stringify(
      (document.getElementById("tallesText").value || "").split(",").map(s => s.trim()).filter(Boolean)
    );

    try {
      const r = await api.post("productos.php", data);
      ui.ok("Producto guardado");
      if (!form.dataset.id) {
        // recién creado → ir a edición para cargar imágenes
        setTimeout(() => location.href = "producto-editar.php?id=" + r.id, 600);
      }
    } catch (e) { ui.err(e.message); }
  });

  /* ============ GESTOR DE IMÁGENES (solo edición) ============ */
  const PID = window.__PRODUCTO_ID__ || 0;
  if (!PID) return;

  const dz = document.getElementById("dropzone");
  const fileInput = document.getElementById("fileInput");
  const list = document.getElementById("imgList");

  function render(imgs) {
    list.innerHTML = imgs.map(im => `
      <div class="img-item ${+im.principal ? "is-main" : ""}" draggable="true" data-id="${im.id}">
        <img src="${im.archivo}" alt="">
        ${+im.principal ? '<span class="img-item__tag">Principal</span>' : ""}
        <div class="img-item__actions">
          ${+im.principal ? "" : '<button class="img-item__btn js-main" title="Marcar principal"><i class="fa-solid fa-star"></i></button>'}
          <button class="img-item__btn js-del" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
        </div>
      </div>`).join("");
  }

  async function load() {
    try { render(await api.get("imagenes.php", { action: "list", producto_id: PID })); }
    catch (e) { ui.err(e.message); }
  }
  load();

  /* Subida */
  dz.addEventListener("click", () => fileInput.click());
  dz.addEventListener("dragover", (e) => { e.preventDefault(); dz.classList.add("dragover"); });
  dz.addEventListener("dragleave", () => dz.classList.remove("dragover"));
  dz.addEventListener("drop", (e) => { e.preventDefault(); dz.classList.remove("dragover"); upload(e.dataTransfer.files); });
  fileInput.addEventListener("change", () => upload(fileInput.files));

  async function upload(files) {
    for (const file of files) {
      const fd = new FormData();
      fd.append("action", "upload");
      fd.append("producto_id", PID);
      fd.append("imagen", file);
      try { await api.upload("imagenes.php", fd); }
      catch (e) { ui.err(e.message); }
    }
    ui.ok("Imágenes actualizadas");
    load();
  }

  /* Acciones (eliminar / principal) */
  list.addEventListener("click", async (e) => {
    const item = e.target.closest(".img-item"); if (!item) return;
    const id = item.dataset.id;
    if (e.target.closest(".js-del")) {
      if (!(await ui.confirm("¿Eliminar esta imagen?", "Sí, eliminar"))) return;
      try { await api.post("imagenes.php", { action: "delete", id }); load(); } catch (er) { ui.err(er.message); }
    }
    if (e.target.closest(".js-main")) {
      try { await api.post("imagenes.php", { action: "main", id }); load(); } catch (er) { ui.err(er.message); }
    }
  });

  /* Reordenar por drag */
  let dragEl = null;
  list.addEventListener("dragstart", (e) => { dragEl = e.target.closest(".img-item"); dragEl.style.opacity = ".4"; });
  list.addEventListener("dragend", () => { if (dragEl) dragEl.style.opacity = ""; dragEl = null; });
  list.addEventListener("dragover", (e) => {
    e.preventDefault();
    const over = e.target.closest(".img-item");
    if (!over || over === dragEl) return;
    const rect = over.getBoundingClientRect();
    const after = (e.clientY - rect.top) / rect.height > .5;
    list.insertBefore(dragEl, after ? over.nextSibling : over);
  });
  list.addEventListener("drop", async () => {
    const orden = [...list.querySelectorAll(".img-item")].map(el => el.dataset.id);
    try { await api.post("imagenes.php", { action: "reorder", orden: JSON.stringify(orden) }); }
    catch (e) { ui.err(e.message); }
  });
})();
