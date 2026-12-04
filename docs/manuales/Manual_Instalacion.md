# Manual de instalación de BookSwap

## 1. Requisitos mínimos

### Hardware

| Recurso | Mínimo |
|---|---|
| Procesador | 2 núcleos |
| Memoria RAM | 4 GB, 8 GB si se usa Docker |
| Disco | 2 GB libres |

### Software

| Opción A · XAMPP | Opción B · Docker |
|---|---|
| XAMPP con PHP 8.3 o superior y MySQL o MariaDB | Docker Desktop |
| Composer 2 | Git |
| Git | |

Extensiones de PHP necesarias: pdo_mysql, mbstring, openssl, fileinfo, zip. En XAMPP vienen activadas.

## 2. Instalación en local con XAMPP

1. Arranca Apache y MySQL desde el panel de XAMPP.
2. Descarga el proyecto:
   ```bash
   git clone https://github.com/DanielRnc/BookSwap.git
   cd BookSwap
   ```
3. Instala las dependencias de PHP:
   ```bash
   composer install
   ```
4. Crea el archivo de configuración y la clave de la aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   En Windows, si `cp` no funciona, usa `copy .env.example .env`.
5. Crea la base de datos. Entra en http://localhost/phpmyadmin y crea una base de datos vacía llamada `bookswap` con cotejamiento `utf8mb4_unicode_ci`.
6. Crea las tablas y los datos de prueba:
   ```bash
   php artisan migrate --seed
   ```
7. Arranca la aplicación:
   ```bash
   php artisan serve
   ```
8. Abre http://localhost:8000

### Alternativa sin Artisan

Si no se puede usar `php artisan migrate`, se puede importar el archivo `database/scripts/bookswap.sql` desde phpMyAdmin en la pestaña Importar. Crea la base de datos, las tablas, los dos usuarios de prueba y tres libros.

## 3. Instalación con Docker

1. Descarga el proyecto como en el paso 2 anterior.
2. Copia el archivo de configuración:
   ```bash
   cp .env.example .env
   ```
3. Edita el `.env` y pon `DB_PASSWORD=root`.
4. Levanta los contenedores:
   ```bash
   docker compose up -d --build
   ```
5. Genera la clave y crea la base de datos:
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed --force
   ```
   El seeder necesita las dependencias de desarrollo. Si da error por Faker, ejecuta antes `docker compose exec app composer install`.
6. Abre http://localhost:8080 para la aplicación y http://localhost:8081 para phpMyAdmin con usuario `root` y contraseña `root`.

Para pararlo: `docker compose down`. Para borrar también la base de datos: `docker compose down -v`.

## 4. Configuración de la base de datos

Los datos de conexión están en el archivo `.env`:

| Variable | Valor en XAMPP | Valor en Docker |
|---|---|---|
| DB_CONNECTION | mysql | mysql |
| DB_HOST | 127.0.0.1 | db, lo pone docker-compose solo |
| DB_PORT | 3306 | 3306 |
| DB_DATABASE | bookswap | bookswap |
| DB_USERNAME | root | root |
| DB_PASSWORD | vacío | root |

Para volver a empezar con la base de datos limpia:

```bash
php artisan migrate:fresh --seed
```

## 5. Variables de entorno

| Variable | Para qué sirve |
|---|---|
| APP_NAME | Nombre que sale en la web |
| APP_ENV | `local` en desarrollo, `production` en el servidor |
| APP_KEY | Clave para cifrar sesiones, se genera con `php artisan key:generate` |
| APP_DEBUG | `true` muestra los errores; en producción tiene que ser `false` |
| APP_URL | Dirección de la web |
| APP_LOCALE | Idioma, `es` |
| DB_* | Conexión a la base de datos |
| SESSION_DRIVER | Dónde se guardan las sesiones, `database` |

El archivo `.env` nunca se sube a GitHub porque tiene contraseñas.

## 6. Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@bookswap.test | password |
| Usuario | usuario@bookswap.test | password |

## 7. Despliegue en un servidor

PENDIENTE: completar cuando se elija el servidor. Pasos generales:

1. Subir el código con `git clone`.
2. `composer install --no-dev --optimize-autoloader`
3. Crear el `.env` con `APP_ENV=production` y `APP_DEBUG=false`.
4. `php artisan key:generate` y `php artisan migrate --force`
5. `php artisan config:cache`, `php artisan route:cache` y `php artisan view:cache`
6. Apuntar el servidor web a la carpeta `public`.
7. Dar permisos de escritura a `storage` y `bootstrap/cache`.

## 8. Procedimiento de actualización

```bash
git pull origin main
composer install
php artisan migrate
php artisan optimize:clear
```

Con Docker:

```bash
git pull origin main
docker compose up -d --build
docker compose exec app php artisan migrate --force
```

Antes de actualizar en producción conviene hacer una copia de la base de datos desde phpMyAdmin o con `mysqldump`.

## 9. Problemas frecuentes

| Problema | Solución |
|---|---|
| `could not find driver` | Activa la extensión `pdo_mysql` en el `php.ini` |
| `Access denied for user` | Revisa `DB_USERNAME` y `DB_PASSWORD` en el `.env` |
| `Unknown database 'bookswap'` | Crea la base de datos vacía antes de migrar |
| `No application encryption key` | Ejecuta `php artisan key:generate` |
| Error 419 al enviar un formulario | La sesión ha caducado, recarga la página |
| El puerto 8000 está ocupado | `php artisan serve --port=8001` |
