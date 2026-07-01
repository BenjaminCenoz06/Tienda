-- ============================================================
--  MARÍA GRACIA · E-COMMERCE · Esquema de base de datos
--  MySQL 8 / MariaDB 10+ · InnoDB · utf8mb4
--  Crea la BD, todas las tablas y datos iniciales (seed).
-- ============================================================

CREATE DATABASE IF NOT EXISTS mariagracia
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mariagracia;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS detalle_pedidos, pedidos, promocion_productos, promociones,
  imagenes_productos, producto_colores, producto_talles, productos,
  subcategorias, categorias, marcas, banners, clientes, usuarios,
  configuracion, newsletter;
SET FOREIGN_KEY_CHECKS = 1;

-- ============================ USUARIOS (admin) ============================
CREATE TABLE usuarios (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nombre        VARCHAR(120) NOT NULL,
  email         VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol           ENUM('admin','empleado') NOT NULL DEFAULT 'empleado',
  activo        TINYINT(1) NOT NULL DEFAULT 1,
  reset_token   VARCHAR(255) NULL,
  reset_expira  DATETIME NULL,
  creado_en     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================ MARCAS ============================
CREATE TABLE marcas (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  nombre  VARCHAR(120) NOT NULL,
  slug    VARCHAR(140) NOT NULL UNIQUE,
  activo  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ============================ CATEGORIAS ============================
CREATE TABLE categorias (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(120) NOT NULL,
  slug        VARCHAR(140) NOT NULL UNIQUE,
  descripcion VARCHAR(255) NULL,
  tagline     VARCHAR(140) NULL,
  icono       VARCHAR(60)  NULL,
  imagen      VARCHAR(255) NULL,
  orden       INT NOT NULL DEFAULT 0,
  meta_titulo VARCHAR(180) NULL,
  meta_desc   VARCHAR(255) NULL,
  activo      TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE subcategorias (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  nombre       VARCHAR(120) NOT NULL,
  slug         VARCHAR(140) NOT NULL,
  activo       TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================ PRODUCTOS ============================
CREATE TABLE productos (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  sku            VARCHAR(60)  NOT NULL UNIQUE,
  nombre         VARCHAR(180) NOT NULL,
  slug           VARCHAR(200) NOT NULL UNIQUE,
  descripcion    TEXT NULL,
  categoria_id   INT NULL,
  subcategoria_id INT NULL,
  marca_id       INT NULL,
  precio         DECIMAL(12,2) NOT NULL DEFAULT 0,
  precio_anterior DECIMAL(12,2) NULL,
  stock          INT NOT NULL DEFAULT 0,
  destacado      TINYINT(1) NOT NULL DEFAULT 0,
  nuevo          TINYINT(1) NOT NULL DEFAULT 0,
  best_seller    TINYINT(1) NOT NULL DEFAULT 0,
  oferta         TINYINT(1) NOT NULL DEFAULT 0,
  estado         ENUM('activo','inactivo','borrador') NOT NULL DEFAULT 'activo',
  rating         DECIMAL(2,1) NOT NULL DEFAULT 0,
  reviews        INT NOT NULL DEFAULT 0,
  meta_titulo    VARCHAR(180) NULL,
  meta_desc      VARCHAR(255) NULL,
  creado_en      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id)    REFERENCES categorias(id)    ON DELETE SET NULL,
  FOREIGN KEY (subcategoria_id) REFERENCES subcategorias(id) ON DELETE SET NULL,
  FOREIGN KEY (marca_id)        REFERENCES marcas(id)        ON DELETE SET NULL,
  INDEX idx_estado (estado),
  INDEX idx_categoria (categoria_id),
  FULLTEXT KEY ft_busqueda (nombre, descripcion, sku)
) ENGINE=InnoDB;

CREATE TABLE imagenes_productos (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  archivo     VARCHAR(255) NOT NULL,
  principal   TINYINT(1) NOT NULL DEFAULT 0,
  orden       INT NOT NULL DEFAULT 0,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE producto_colores (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  nombre      VARCHAR(60) NOT NULL,
  hex         VARCHAR(9)  NOT NULL,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE producto_talles (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  talle       VARCHAR(20) NOT NULL,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================ PROMOCIONES ============================
CREATE TABLE promociones (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  nombre       VARCHAR(160) NOT NULL,
  tipo         ENUM('porcentaje','monto') NOT NULL DEFAULT 'porcentaje',
  valor        DECIMAL(12,2) NOT NULL DEFAULT 0,
  alcance      ENUM('producto','categoria','todo') NOT NULL DEFAULT 'producto',
  categoria_id INT NULL,
  fecha_inicio DATE NULL,
  fecha_fin    DATE NULL,
  activo       TINYINT(1) NOT NULL DEFAULT 1,
  creado_en    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE promocion_productos (
  promocion_id INT NOT NULL,
  producto_id  INT NOT NULL,
  PRIMARY KEY (promocion_id, producto_id),
  FOREIGN KEY (promocion_id) REFERENCES promociones(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id)  REFERENCES productos(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================ BANNERS ============================
CREATE TABLE banners (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  titulo       VARCHAR(180) NULL,
  subtitulo    VARCHAR(255) NULL,
  texto_boton  VARCHAR(80)  NULL,
  link         VARCHAR(255) NULL,
  imagen       VARCHAR(255) NULL,
  orden        INT NOT NULL DEFAULT 0,
  activo       TINYINT(1) NOT NULL DEFAULT 1,
  fecha_inicio DATE NULL,
  fecha_fin    DATE NULL
) ENGINE=InnoDB;

-- ============================ CLIENTES ============================
CREATE TABLE clientes (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nombre        VARCHAR(160) NOT NULL,
  email         VARCHAR(160) NOT NULL UNIQUE,
  telefono      VARCHAR(40)  NULL,
  direccion     VARCHAR(255) NULL,
  ciudad        VARCHAR(120) NULL,
  activo        TINYINT(1) NOT NULL DEFAULT 1,
  creado_en     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================ PEDIDOS ============================
CREATE TABLE pedidos (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  codigo      VARCHAR(20) NOT NULL UNIQUE,
  cliente_id  INT NULL,
  total       DECIMAL(12,2) NOT NULL DEFAULT 0,
  estado      ENUM('pendiente','pagado','preparando','enviado','entregado','cancelado')
              NOT NULL DEFAULT 'pendiente',
  metodo_pago VARCHAR(60) NULL,
  notas       VARCHAR(255) NULL,
  creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
  INDEX idx_estado (estado)
) ENGINE=InnoDB;

CREATE TABLE detalle_pedidos (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id     INT NOT NULL,
  producto_id   INT NULL,
  nombre_producto VARCHAR(180) NOT NULL,
  precio        DECIMAL(12,2) NOT NULL,
  cantidad      INT NOT NULL DEFAULT 1,
  color         VARCHAR(60) NULL,
  talle         VARCHAR(20) NULL,
  FOREIGN KEY (pedido_id)  REFERENCES pedidos(id)   ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================ CONFIGURACION ============================
CREATE TABLE configuracion (
  clave  VARCHAR(60) PRIMARY KEY,
  valor  TEXT NULL
) ENGINE=InnoDB;

-- ============================ NEWSLETTER ============================
CREATE TABLE newsletter (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  email     VARCHAR(160) NOT NULL UNIQUE,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
--  SEED · Datos iniciales
-- ============================================================

-- NOTA: el usuario administrador NO se crea aquí (la contraseña debe
-- hashearse con PHP). Después de importar este script, abrí una vez:
--   http://localhost/Tienda/admin/setup.php
-- Eso crea el admin:  admin@mariagracia.com  /  admin123  (cambiala luego).

-- Configuración general de la tienda (datos reales)
INSERT INTO configuracion (clave, valor) VALUES
('tienda_nombre', 'María Gracia'),
('tienda_descripcion', 'Showroom de ropa femenina en Córdoba.'),
('logo', ''),
('favicon', ''),
('whatsapp', '543516009110'),
('email', 'contacto@mariagracia.com'),
('telefono', '0351 422-7763'),
('direccion', 'Rondeau 308, X5000AVH · Córdoba'),
('horarios', 'Lunes a Sábado · cierra a las 21 h'),
('instagram', 'https://www.instagram.com/mariagracia.cba'),
('facebook', 'https://www.facebook.com/mariagracia.cba'),
('envio_gratis_desde', '90000'),
('cuotas', '6'),
('moneda', '$');

-- Marcas
INSERT INTO marcas (nombre, slug) VALUES ('María Gracia', 'maria-gracia'), ('Sin marca', 'sin-marca');

-- Categorías (coinciden con la tienda)
INSERT INTO categorias (nombre, slug, tagline, icono, imagen, orden) VALUES
('Remeras','remeras','Básicos elevados','fa-shirt','https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=70',1),
('Sweaters','sweaters','Tejidos de autor','fa-mitten','https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=900&q=70',2),
('Abrigos','abrigos','Siluetas de estación','fa-vest','https://images.unsplash.com/photo-1539533018447-63fcce2678e3?auto=format&fit=crop&w=900&q=70',3),
('Jeans','jeans','Denim atemporal','fa-socks','https://images.unsplash.com/photo-1582418702059-97ebafb35d09?auto=format&fit=crop&w=900&q=70',4),
('Pantalones','pantalones','Sastrería relajada','fa-person-dress','https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=900&q=70',5),
('Vestidos','vestidos','Para cada momento','fa-person-dress','https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=900&q=70',6),
('Accesorios','accesorios','El detalle final','fa-gem','https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=900&q=70',7);

-- Productos de ejemplo (se pueden borrar/editar desde el panel)
INSERT INTO productos (sku, nombre, slug, descripcion, categoria_id, marca_id, precio, precio_anterior, stock, nuevo, best_seller, oferta, estado, rating, reviews) VALUES
('MG-P01','Vestido Lino Toscana','vestido-lino-toscana','Vestido midi de lino lavado con caída fluida y cintura definida.',6,1,89900,119900,12,1,1,1,'activo',4.8,124),
('MG-P02','Sweater Oversize Cashmere','sweater-oversize-cashmere','Tejido suave de mezcla cashmere con silueta amplia.',2,1,74900,NULL,8,0,1,0,'activo',4.9,87),
('MG-P03','Abrigo Largo Camel','abrigo-largo-camel','Abrigo recto de paño con solapas clásicas.',3,1,159900,199900,5,0,1,1,'activo',4.7,56),
('MG-P05','Remera Algodón Pima','remera-algodon-pima','Remera de algodón pima de alta densidad.',1,1,28900,36900,40,0,1,1,'activo',4.8,341),
('MG-P07','Vestido Slip Satén','vestido-slip-saten','Vestido lencero de satén con tiras finas.',6,1,69900,84900,14,0,1,1,'activo',4.9,152),
('MG-P10','Blazer Doble Botonadura','blazer-doble-botonadura','Blazer entallado de doble botonadura.',3,1,109900,NULL,9,0,1,0,'activo',4.9,98);

-- Imágenes de ejemplo (URLs; el panel sube archivos a /uploads)
INSERT INTO imagenes_productos (producto_id, archivo, principal, orden) VALUES
(1,'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=70',1,0),
(1,'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=800&q=70',0,1),
(2,'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=800&q=70',1,0),
(3,'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?auto=format&fit=crop&w=800&q=70',1,0),
(4,'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=70',1,0),
(5,'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=70',1,0),
(6,'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=800&q=70',1,0);

INSERT INTO producto_colores (producto_id, nombre, hex) VALUES
(1,'Marfil','#EFE9DD'),(1,'Arena','#C9B79C'),(1,'Negro','#1F1F1F'),
(2,'Camel','#BFA58A'),(2,'Crudo','#EDE6D8'),
(3,'Camel','#BFA58A'),(3,'Gris','#8C8C8C');

INSERT INTO producto_talles (producto_id, talle) VALUES
(1,'XS'),(1,'S'),(1,'M'),(1,'L'),
(2,'S'),(2,'M'),(2,'L'),
(3,'S'),(3,'M'),(3,'L');

-- Banners del home
INSERT INTO banners (titulo, subtitulo, texto_boton, link, imagen, orden, activo) VALUES
('El arte de vestir con calma','Nueva temporada · 2026','Comprar ahora','productos.html',
 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1600&q=70',1,1),
('Tonos tierra, luz natural','Edición limitada','Ver vestidos','productos.html?cat=vestidos',
 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1600&q=70',2,1);

-- Clientes / pedidos demo (para ver el panel con datos)
INSERT INTO clientes (nombre, email, telefono, ciudad) VALUES
('Rocío Lluch','rocio@example.com','3515550001','Córdoba'),
('Hebe Santucho','hebe@example.com','3515550002','Córdoba');

INSERT INTO pedidos (codigo, cliente_id, total, estado, metodo_pago) VALUES
('MG-1001',1,164800,'pendiente','Tarjeta'),
('MG-1002',2,74900,'enviado','Transferencia');

INSERT INTO detalle_pedidos (pedido_id, producto_id, nombre_producto, precio, cantidad, color, talle) VALUES
(1,1,'Vestido Lino Toscana',89900,1,'Marfil','M'),
(1,4,'Remera Algodón Pima',28900,1,'Blanco','S'),
(2,2,'Sweater Oversize Cashmere',74900,1,'Camel','M');
