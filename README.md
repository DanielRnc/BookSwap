# 📚 BookSwap

Aplicación web para prestar e intercambiar libros entre particulares de la misma zona.
Los usuarios publican los libros que ya han leído, buscan en el catálogo y piden prestados los que les interesan.

Proyecto Intermodular de 2º de Desarrollo de Aplicaciones Web · IES Juan Bosco · Curso 2026/2027.

## Equipo

| Nombre | Rol en el proyecto |
|---|---|
| PENDIENTE | Coordinación y backend |
| PENDIENTE | Backend y base de datos |
| PENDIENTE | Frontend y accesibilidad |
| PENDIENTE | Pruebas y calidad |
| PENDIENTE | Despliegue y documentación |

## Funcionalidades

- Registro e inicio de sesión con contraseñas cifradas y límite de intentos.
- Dos roles: administrador y usuario estándar.
- CRUD de libros: publicar, ver, editar y borrar.
- CRUD de préstamos: solicitar, consultar, aceptar, rechazar, marcar como devuelto, cancelar y borrar.
- Comentarios y valoraciones en cada libro.
- Panel de administración para gestionar usuarios, libros, préstamos y moderar comentarios.
- Zona pública con inicio, catálogo y detalle de libros; zona privada con perfil, préstamos y panel.
- Validación en el navegador con JavaScript y en el servidor con Laravel.
- Buscador por título, autor y género sobre más de 1000 libros.

## Tecnologías

| Parte | Tecnología |
|---|---|
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5 |
| Backend | PHP 8.3 y Laravel 13 |
| Base de datos | MySQL 8 o MariaDB |
| Control de versiones | Git y GitHub |
| Despliegue | XAMPP o Docker |

## Guía rápida

Hace falta PHP 8.3 o superior, Composer y MySQL.

```bash
git clone https://github.com/DanielRnc/BookSwap.git
cd BookSwap
composer install
cp .env.example .env
php artisan key:generate
```

Crea una base de datos vacía llamada `bookswap`, revisa usuario y contraseña en `.env` y después:

```bash
php artisan migrate --seed
php artisan serve
```

La aplicación queda en http://localhost:8000.

Con Docker basta con `cp .env.example .env`, poner `DB_PASSWORD=root` en el `.env` y lanzar `docker compose up -d --build`.
Los pasos completos están en el [manual de instalación](docs/manuales/Manual_Instalacion.md).

### Cuentas de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@bookswap.test | password |
| Usuario | usuario@bookswap.test | password |

El seeder crea además 30 usuarios, 1000 libros, 150 préstamos y 200 comentarios.

### Tests

```bash
php artisan test
```

## Estructura del repositorio

```
app/Http/Controllers   Controladores, incluida la carpeta Admin del panel
app/Http/Middleware    EsAdmin: protege el panel de administración
app/Models             User, Libro, Prestamo, Comentario
database/migrations    Tablas de la base de datos
database/seeders       Datos de prueba
database/scripts       bookswap.sql para crear la BD a mano sin Artisan
public/js              validacion.js: validación en cliente
resources/views        Vistas Blade
routes/web.php         Rutas de la zona pública, privada y de administración
tests/Feature          Pruebas automáticas
docs/                  Memoria, manuales, diagramas y planificación
```

## Ramas

| Rama | Uso |
|---|---|
| `main` | Versión estable, lo que se entrega |
| `dev` | Integración del trabajo de todos |
| `feature/...` | Una rama por funcionalidad, sale de `dev` y vuelve a `dev` con un pull request |

Normas de commits: mensajes en español, en presente y que digan qué cambia, por ejemplo `Añade validación de ISBN en el formulario de libros`.

## Documentación

- [Memoria del proyecto](docs/memoria/Memoria_BookSwap.md)
- [Manual de instalación](docs/manuales/Manual_Instalacion.md)
- [Manual de usuario](docs/manuales/Manual_Usuario.md)
- [Diagramas](docs/diagramas/Diagramas.md)
- [Planificación y Gantt](docs/planificacion/Planificacion.md)

## Estado del prototipo

Esta es la primera versión del proyecto. El código se ha generado sin poder ejecutar `composer install`, así que lo primero es instalarlo en local y lanzar `php artisan test` para confirmar que todo funciona.
