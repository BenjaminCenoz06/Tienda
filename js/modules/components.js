/* ============================================================
   components.js · Inyecta los parciales HTML reutilizables
   (header, drawers, footer) en cada página. Un solo origen.
   ============================================================ */
import { getConfig } from "./data.js";

async function inject(id, url) {
  const host = document.getElementById(id);
  if (!host) return;
  try {
    const res = await fetch(url);
    host.innerHTML = await res.text();
  } catch (err) {
    console.error(`[LUMÉ] No se pudo inyectar ${url}`, err);
  }
}

async function applyDynamicConfig() {
  try {
    const config = await getConfig();
    if (!config) return;

    // 1) Actualizar nombre de la marca
    if (config.tienda_nombre) {
      const brandText = config.tienda_nombre;
      
      // Logo del Header
      const headerLogo = document.querySelector(".header__logo");
      if (headerLogo) {
        const parts = brandText.split(" ");
        if (parts.length > 1) {
          headerLogo.innerHTML = `${parts[0]}<span>&nbsp;${parts.slice(1).join(" ")}</span>`;
        } else {
          headerLogo.innerHTML = brandText;
        }
      }
      
      // Logo del Footer
      const footerLogo = document.querySelector(".footer__logo");
      if (footerLogo) {
        const parts = brandText.split(" ");
        if (parts.length > 1) {
          footerLogo.innerHTML = `${parts[0]}<span>&nbsp;${parts.slice(1).join(" ")}</span>`;
        } else {
          footerLogo.innerHTML = brandText;
        }
      }

      // Copyright del Footer
      const footerCopy = document.querySelector(".footer__copy");
      if (footerCopy) {
        const y = document.getElementById("year")?.textContent || new Date().getFullYear();
        footerCopy.innerHTML = `© <span id="year">${y}</span> ${brandText} — Todos los derechos reservados.`;
      }
    }

    // 2) Descripción de la tienda
    if (config.tienda_descripcion) {
      const footerDesc = document.querySelector(".footer__brand p");
      if (footerDesc) footerDesc.textContent = config.tienda_descripcion;
    }

    // 3) Barra de anuncio dinámica
    const announceBar = document.querySelector(".announce__track");
    if (announceBar) {
      const parts = [];
      if (config.direccion) parts.push(`Showroom: ${config.direccion}`);
      if (config.envio_gratis_desde) {
        const amount = Number(config.envio_gratis_desde).toLocaleString("es-AR");
        parts.push(`Envíos gratis desde $${amount}`);
      }
      if (config.cuotas) parts.push(`${config.cuotas} cuotas sin interés`);
      if (parts.length > 0) {
        announceBar.textContent = parts.join(" · ");
      }
    }

    // 4) Enlaces de Instagram
    if (config.instagram) {
      document.querySelectorAll('a[href*="instagram.com"]').forEach(a => {
        a.href = config.instagram;
        if (a.textContent.includes("@")) {
          const icon = a.querySelector("i");
          const username = config.instagram.split("/").filter(Boolean).pop() || "mariagracia";
          a.innerHTML = "";
          if (icon) a.appendChild(icon);
          a.innerHTML += `&nbsp; @${username}`;
        }
      });
    }

    // 5) Enlaces de Facebook
    if (config.facebook) {
      document.querySelectorAll('a[href*="facebook.com"]').forEach(a => {
        a.href = config.facebook;
      });
    }

    // 6) Enlaces de WhatsApp
    if (config.whatsapp) {
      document.querySelectorAll('a[href*="wa.me"]').forEach(a => {
        a.href = `https://wa.me/${config.whatsapp}`;
      });
    }

    // 7) Teléfono
    if (config.telefono) {
      document.querySelectorAll('a[href^="tel:"]').forEach(a => {
        a.href = `tel:${config.telefono.replace(/\s+/g, '')}`;
        const icon = a.querySelector("i");
        a.innerHTML = "";
        if (icon) a.appendChild(icon);
        a.innerHTML += `&nbsp; ${config.telefono}`;
      });
    }

    // 8) Dirección física
    if (config.direccion) {
      document.querySelectorAll('a[href*="google.com/maps"]').forEach(a => {
        const icon = a.querySelector("i");
        a.innerHTML = "";
        if (icon) a.appendChild(icon);
        a.innerHTML += `&nbsp; ${config.direccion}`;
      });
    }

    // 9) Horarios
    if (config.horarios) {
      const clockIcon = document.querySelector('.footer__col i.fa-clock');
      if (clockIcon) {
        const link = clockIcon.closest("a") || clockIcon.parentElement;
        if (link) {
          link.innerHTML = `<i class="fa-regular fa-clock"></i>&nbsp; ${config.horarios}`;
        }
      }
    }
  } catch (err) {
    console.error("Error aplicando config dinámica:", err);
  }
}

export async function loadComponents() {
  await Promise.all([
    inject("site-header",  "components/header.html"),
    inject("site-drawers", "components/drawers.html"),
    inject("site-footer",  "components/footer.html")
  ]);
  // Año dinámico en el footer
  const y = document.getElementById("year");
  if (y) y.textContent = new Date().getFullYear();

  // Aplicar configuraciones de negocio dinámicas
  await applyDynamicConfig();
}
