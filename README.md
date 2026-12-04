# 📚 BookSwap

Aplicación web para prestar e intercambiar libros entre particulares.

Proyecto Intermodular de 2º de Desarrollo de Aplicaciones Web · IES Juan Bosco · Curso 2026/2027.

## Tecnologías

PHP 8.3 con Laravel, MySQL, HTML5, CSS3, JavaScript y Bootstrap 5.

## Ramas

- `main`: versión estable.
- `dev`: integración.
- `feature/...`: una rama por funcionalidad, sale de `dev` y vuelve a `dev` con pull request.

## Puesta en marcha

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```
