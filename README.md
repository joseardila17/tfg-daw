# Sportify · Tienda online de deportes

Tienda online de complementos deportivos desarrollada como **proyecto de fin de ciclo del Grado Superior en Desarrollo de Aplicaciones Web (DAW)**. Incluye la parte pública para los clientes y un panel de administración para gestionar el catálogo, los pedidos y los usuarios.

## Funcionalidades

**Para los clientes**
- Catálogo de productos con categorías, buscador y ficha de producto con tallas.
- Carrito de la compra con cupones de descuento, lista de deseos y reseñas de productos.
- Proceso de pago y pedidos, con **factura en PDF** y factura de devolución.
- Registro con **verificación del correo mediante un código**, inicio de sesión y recuperación de contraseña.
- Perfil de usuario, notificaciones dentro de la aplicación, formulario de contacto y suscripción.

**Para los administradores**
- Gestión de productos y tallas, categorías, fabricantes y proveedores.
- Gestión de descuentos y de pedidos.
- Gestión de usuarios.

## Tecnologías

| Parte | Tecnología |
| --- | --- |
| Backend | PHP 8.2+ y Laravel 12 |
| Interfaz | Blade, Livewire 3 y TailwindCSS 4 (con Vite) |
| Base de datos | MySQL / MariaDB |
| Otras librerías | DomPDF (facturas), SweetAlert, Wire Elements Modal, Laravel Lang (traducciones) |

## Requisitos

- **PHP 8.2 o superior** con las extensiones `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml` y `zip`.
- **Composer 2**.
- **Node.js 20 o superior** y npm.
- **MySQL 8 o MariaDB 10.6 o superior**.
- Conexión a internet: parte de las librerías de la interfaz (iconos, fuentes, etc.) se cargan desde CDN.

> En Windows, la forma más sencilla de tenerlo todo es [Laragon](https://laragon.org/) (incluye PHP, MySQL, Composer y Node). Con XAMPP también funciona, pero tendrás que activar `bcmath` e `intl` en `php.ini` quitando el `;` delante de `extension=bcmath` y `extension=intl`.

## Instalación

1. **Clona el repositorio** e instala las dependencias:

   ```bash
   git clone https://github.com/joseardila17/tfg-daw.git
   cd tfg-daw
   composer install
   npm install
   ```

2. **Crea el archivo de configuración** y genera la clave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   En PowerShell, sustituye la primera línea por `copy .env.example .env`.

3. **Crea la base de datos** vacía (por ejemplo, desde phpMyAdmin o la consola de MySQL):

   ```sql
   CREATE DATABASE sportify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

   Después abre `.env` y ajusta `DB_USERNAME` y `DB_PASSWORD` con los datos de tu servidor MySQL. Por defecto el usuario es `root` sin contraseña, y la base de datos se llama `sportify`.

4. **Crea las tablas y carga los datos de ejemplo**:

   ```bash
   php artisan migrate --seed
   ```

5. **Compila los estilos y arranca la aplicación** (en dos terminales distintas):

   ```bash
   npm run dev
   ```

   ```bash
   php artisan serve
   ```

   Abre <http://localhost:8000> en el navegador.

Si solo quieres ver la web sin modificar los estilos, puedes ejecutar `npm run build` una vez en lugar de dejar `npm run dev` abierto.

## Usuarios de demostración

Los datos de ejemplo crean dos cuentas para probar cada perfil:

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Cliente | `josemanuel.ardila@cliente.com` | `Cliente123+` |
| Administrador | `elena.fernandez@admin.com` | `Admin123+` |

Son cuentas de prueba creadas por el seeder. Cámbialas si despliegas el proyecto en un servidor real.

## Correos y código de verificación

Por defecto `MAIL_MAILER=log`: la aplicación **no envía correos reales**, los escribe en `storage/logs/laravel.log`. Si te registras con una cuenta nueva, el código de verificación de 6 dígitos aparece en ese archivo. Para enviar correos de verdad, configura un servidor SMTP (Mailtrap, Gmail, etc.) en las variables `MAIL_*` del archivo `.env`.

## Tests

Las pruebas usan una base de datos propia para no tocar la de desarrollo. Créala una vez:

```sql
CREATE DATABASE sportify_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Y ejecútalas con:

```bash
php artisan test
```

El usuario y la contraseña de MySQL se toman de tu `.env`.

## Problemas frecuentes

- **`ext-bcmath` is missing al hacer `composer install`:** activa la extensión `bcmath` en tu `php.ini`.
- **Error `index ... already exists` al migrar:** estás usando SQLite. Las migraciones están pensadas para MySQL / MariaDB, comprueba que `DB_CONNECTION=mysql` en tu `.env`.
- **La página se ve sin estilos:** ejecuta `npm run dev` (o `npm run build`) y comprueba que tienes conexión a internet para las librerías externas.
- **No me deja iniciar sesión con una cuenta nueva:** primero hay que verificar el correo con el código (ver más arriba).

## Estructura del proyecto

```
app/Http/Controllers/   Controladores (Productos, Registro, Usuarios, Notificaciones)
app/Models/             Modelos Eloquent
app/Notifications/      Notificaciones y correos
database/migrations/    Esquema de la base de datos
database/seeders/       Datos de ejemplo
resources/views/        Vistas Blade
routes/web.php          Rutas de la aplicación
tests/                  Pruebas automáticas
```

## Autor

**José Manuel Ardila Alba** · [GitHub](https://github.com/joseardila17) · [LinkedIn](https://www.linkedin.com/in/jos%C3%A9-manuel-ardila-alba-9b7393306/)

Proyecto académico desarrollado con fines educativos.
