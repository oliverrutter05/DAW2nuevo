# Aplicación Web del Club — Control de Acceso por Roles

## Estructura de carpetas
- `config/db.php`: Conexión PDO a MySQL.
- `includes/auth.php`: Gestión de sesión, roles (`admin` / `socio` / anónimo) y secciones permitidas.
- `includes/header.php` y `includes/footer.php`: Cabecera con menú dinámico y botón de cierre de sesión personalizado, más pie de página.
- `index.php`: Enrutador principal de secciones.
- `logout.php`: Cierre de sesión seguro.
- `sections/`: Vistas y lógica de `inicio`, `servicios`, `testimonios`, `noticias`, `acceder`, `mis_datos`, `mis_citas`, `socios`, `citas` y `productos`.
- `assets/css/styles.css` y `assets/js/app.js`: Estilos responsivos, calendario interactivo de citas y filtro/carrito de productos.
- `sql/database.sql`: Script de creación de tablas, usuario administrador (`id=0`, `usuario='admin'`, contraseña hasheada) y datos de ejemplo.

## Instalación rápida
1. Importa `sql/database.sql` en tu servidor MySQL/MariaDB.
2. Ajusta `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS` en `config/db.php` si es necesario.
3. Usa PHP 8+ con las extensiones `pdo_mysql`, `fileinfo` y `mbstring`; coloca la carpeta en tu servidor local (XAMPP / Laragon / Apache) y abre `index.php`.

## Credenciales de prueba
- Administrador: `admin` / `admin`.
- Socia Lucía: `lucia` / `1234`.
- Socio Carlos: `carlos` / `1234`.

Las contraseñas de estas cuentas se guardan con hashes compatibles con `password_verify()`. Cambia las credenciales de prueba antes de publicar la aplicación.

La tienda conserva el catálogo, el filtro y el carrito de cliente ya implementados, junto con el alta y la eliminación de productos del administrador. Los enunciados de las unidades 6, 7, 11 y 12 no están incluidos en el proyecto; no se han supuesto ni añadido requisitos adicionales.
