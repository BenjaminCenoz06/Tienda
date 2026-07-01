# Poner el ADMIN online y conectarlo con la tienda (Netlify)

La tienda pública vive en **Netlify** (estática). El **panel `/admin` + la API + MySQL**
necesitan un hosting con **PHP 8+ y MySQL**. Esta guía usa **InfinityFree** (gratis),
pero sirve igual para cualquier cPanel/Hostinger.

Al final, lo que cargues en el `/admin` se verá **en vivo** en la tienda de Netlify.

---

## 1) Crear la cuenta y el hosting en InfinityFree

1. Entrá a **https://infinityfree.com** → **Sign Up** (gratis).
2. Confirmá el mail y logueate en el **Client Area**.
3. **Create Account** → elegí un subdominio gratis, por ej.
   `mariagracia.infinityfreeapp.com` (anotá la URL, la vas a necesitar).
4. Esperá 1-2 min a que el hosting quede "Activo".

## 2) Crear la base de datos MySQL

1. En el hosting → **Control Panel** → **MySQL Databases**.
2. Creá una base, por ej. `mariagracia`. El panel te va a mostrar:
   - **DB Name:** `if0_XXXXXXX_mariagracia`
   - **DB User:** `if0_XXXXXXX`
   - **DB Host:** `sqlXXX.infinityfree.com`  ← ¡NO uses `localhost`!
   - **Password:** la de tu cuenta InfinityFree
   Anotá esos 4 datos.

## 3) Importar las tablas

1. Control Panel → **phpMyAdmin** (al lado de la base creada).
2. En el panel izquierdo, **hacé clic en tu base** `if0_..._mariagracia`
   (importante: que quede seleccionada).
3. Pestaña **Import** → **Choose File** → subí **`database/schema-hosting.sql`**
   (la versión SIN `CREATE DATABASE`, pensada para hosting) → **Go**.
4. Deberías ver las tablas creadas (productos, categorías, usuarios, etc.) con datos de ejemplo.

## 4) Subir los archivos del proyecto

1. Control Panel → **Online File Manager** (o FTP con FileZilla).
2. Entrá a la carpeta **`htdocs`**.
3. Subí **todo el proyecto** ahí dentro (podés arrastrar el .zip del repo y extraerlo).
   > Podés omitir `.git`, `node_modules` y `tools/` — no hacen falta en el hosting.

## 5) Configurar las credenciales de producción

1. En `htdocs/config/`, copiá `config.local.example.php` como **`config.local.php`**.
2. Editá `config.local.php` con los datos del paso 2:
   ```php
   define('DB_HOST', 'sqlXXX.infinityfree.com');
   define('DB_NAME', 'if0_XXXXXXX_mariagracia');
   define('DB_USER', 'if0_XXXXXXX');
   define('DB_PASS', 'TU_CONTRASEÑA');
   define('BASE_URL', '');      // el sitio está en la raíz del dominio
   define('APP_DEBUG', false);
   ```
3. Guardá. (Este archivo NO está en el repo, es solo del hosting.)

## 6) Crear el usuario administrador

1. Abrí en el navegador: `https://TU-DOMINIO/admin/setup.php`
2. Te va a crear el admin inicial:
   - **Email:** `admin@mariagracia.com`
   - **Contraseña:** `admin123`
3. **Borrá `admin/setup.php`** del hosting (por seguridad).
4. Entrá a `https://TU-DOMINIO/admin/login.php` y cambiá la contraseña en **Usuarios**.

✅ Probá que la API responde: abrí `https://TU-DOMINIO/api/productos.php`
   → tenés que ver un JSON `{"ok":true,"data":[...]}`.

## 7) Conectar la tienda de Netlify con el admin

1. En el repo, editá **`js/config.js`** y poné tu dominio en `API_BASE`:
   ```js
   export const API_BASE = "https://mariagracia.infinityfreeapp.com"; // SIN barra final
   ```
2. Guardá, `git add`, `git commit` y `git push`.
3. Netlify redeploya solo. Desde ahora, la tienda lee los productos, categorías,
   config y banners **en vivo** desde tu panel admin. 🎉

---

## Notas

- **CORS** ya está resuelto: la API manda `Access-Control-Allow-Origin: *` para
  que Netlify pueda leerla (ver `config/config.php`).
- Si `API_BASE` queda vacío, la tienda sigue funcionando sola con los JSON de `/data`.
- InfinityFree es gratis pero tiene límites (y a veces muestra una pantalla de
  verificación la primera vez). Para un negocio real conviene un hosting pago
  (Hostinger, etc.): los pasos son idénticos.
- **Imágenes:** las que subas por el admin quedan en `/uploads` del hosting y se
  sirven desde ahí; se ven en la tienda de Netlify vía la URL absoluta del hosting.
