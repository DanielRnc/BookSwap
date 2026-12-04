# Memoria del proyecto BookSwap

**Proyecto Intermodular · Desarrollo de Aplicaciones Web**
**IES Juan Bosco · Alcázar de San Juan · Curso 2026/2027**

**Autores:** PENDIENTE
**Tutora/Tutor:** PENDIENTE
**Fecha de entrega:** PENDIENTE

> Este documento es el borrador de la memoria. Los apartados marcados con PENDIENTE hay que completarlos a medida que avance el proyecto. Al final se exporta a PDF.

---

## Índice

1. Introducción
2. Justificación
3. Análisis de requisitos
4. Diseño del sistema
5. Planificación
6. Implementación
7. Pruebas
8. Despliegue
9. Conclusión
10. Bibliografía
11. Anexos

---

## 1. Introducción

### 1.1 Descripción del proyecto

BookSwap es una aplicación web que permite a particulares prestarse libros entre sí. Cada usuario publica los libros que tiene en casa y ya ha leído, y el resto de usuarios puede buscarlos y pedirlos prestados durante un periodo de tiempo. El propietario decide si acepta o rechaza cada solicitud y marca el libro como devuelto cuando lo recupera.

Además, los usuarios pueden dejar opiniones y valoraciones en cada libro, y un administrador se encarga de gestionar usuarios, contenidos y moderar los comentarios.

### 1.2 Objetivo general

Desarrollar una aplicación web completa que facilite el préstamo de libros entre personas de una misma zona, aplicando los conocimientos del ciclo de Desarrollo de Aplicaciones Web.

### 1.3 Objetivos específicos

- Permitir el registro y el inicio de sesión de usuarios de forma segura.
- Diferenciar entre usuario estándar y administrador con permisos distintos.
- Gestionar los libros con un CRUD completo.
- Gestionar los préstamos con un CRUD completo y un flujo de estados.
- Ofrecer un buscador rápido por título, autor y género.
- Proporcionar un panel de administración con moderación de contenido.
- Cumplir criterios de accesibilidad, usabilidad, seguridad y rendimiento.
- Desplegar la aplicación y documentarla con memoria y manuales.

---

## 2. Justificación

PENDIENTE: redactar con vuestras palabras. Ideas para desarrollar:

- Muchas personas tienen libros en casa que ya han leído y que no vuelven a abrir.
- Comprar libros nuevos es caro y no todo el mundo tiene una biblioteca cerca con lo que busca.
- Prestar libros reduce el consumo de papel y da una segunda vida a lo que ya existe.
- En pueblos y ciudades medianas como Alcázar de San Juan no hay una plataforma local para esto.
- Las redes sociales y los grupos de mensajería no sirven para llevar el control de quién tiene cada libro.

**Necesidad que cubre:** un sitio único donde ver qué libros hay disponibles cerca, pedirlos y llevar el registro de los préstamos.

---

## 3. Análisis de requisitos

### 3.1 Requisitos funcionales

| Código | Requisito | Prioridad |
|---|---|---|
| RF01 | El visitante puede registrarse con nombre, correo, ciudad y contraseña | Alta |
| RF02 | El usuario puede iniciar y cerrar sesión | Alta |
| RF03 | Existen dos roles: administrador y usuario estándar | Alta |
| RF04 | Cualquiera puede ver la página de inicio, el catálogo y el detalle de un libro sin registrarse | Alta |
| RF05 | Cualquiera puede buscar libros por título o autor y filtrar por género | Alta |
| RF06 | El usuario puede publicar libros | Alta |
| RF07 | El usuario puede editar y borrar sus propios libros | Alta |
| RF08 | El usuario puede solicitar en préstamo un libro disponible de otra persona indicando fechas | Alta |
| RF09 | El propietario puede aceptar o rechazar una solicitud pendiente | Alta |
| RF10 | El propietario puede marcar un préstamo como devuelto | Alta |
| RF11 | El solicitante puede cancelar o borrar una solicitud pendiente | Media |
| RF12 | El usuario ve en su perfil sus libros, sus solicitudes y las solicitudes que recibe | Alta |
| RF13 | El usuario puede comentar y valorar libros de 1 a 5 | Media |
| RF14 | El administrador puede ver usuarios, cambiar su rol y borrarlos | Alta |
| RF15 | El administrador puede editar y borrar cualquier libro y préstamo | Alta |
| RF16 | El administrador puede ocultar, mostrar y borrar comentarios | Media |
| RF17 | El panel de administración muestra un resumen con cifras | Baja |

### 3.2 Requisitos no funcionales

| Código | Tipo | Requisito |
|---|---|---|
| RNF01 | Seguridad | Las contraseñas se guardan cifradas con bcrypt |
| RNF02 | Seguridad | Todos los formularios llevan token CSRF |
| RNF03 | Seguridad | El login admite un máximo de 5 intentos por minuto |
| RNF04 | Seguridad | Los datos se validan en el servidor antes de guardarse |
| RNF05 | Seguridad | Un usuario solo puede modificar sus propios datos salvo que sea administrador |
| RNF06 | Usabilidad | Los formularios se validan en el navegador y muestran el error junto al campo |
| RNF07 | Usabilidad | El diseño se adapta a móvil, tablet y ordenador |
| RNF08 | Accesibilidad | Etiquetas en todos los campos, textos alternativos, contraste suficiente y navegación con teclado |
| RNF09 | Rendimiento | Una búsqueda sobre 1000 libros tarda menos de 1 segundo en local |
| RNF10 | Mantenibilidad | El código sigue el patrón MVC de Laravel y se guarda en Git con ramas |
| RNF11 | Portabilidad | La aplicación puede desplegarse con XAMPP o con Docker |
| RNF12 | Idioma | La interfaz y los mensajes de error están en español |

---

## 4. Diseño del sistema

Los diagramas están en [docs/diagramas/Diagramas.md](../diagramas/Diagramas.md). Para el PDF hay que exportarlos como imagen e insertarlos aquí.

### 4.1 Diagramas UML

- Casos de uso: PENDIENTE insertar imagen.
- Clases: PENDIENTE insertar imagen.
- Secuencia del préstamo: PENDIENTE insertar imagen.

### 4.2 Modelo entidad-relación

PENDIENTE insertar imagen.

Tablas principales:

- **users:** usuarios con su rol.
- **libros:** cada libro pertenece a un usuario.
- **prestamos:** relaciona un libro con el usuario que lo pide, con fechas y estado.
- **comentarios:** opiniones de usuarios sobre libros, con un campo visible para la moderación.

### 4.3 Arquitectura

Aplicación cliente-servidor con el patrón Modelo Vista Controlador de Laravel. PENDIENTE insertar diagrama y explicar cada capa.

### 4.4 Diseño de interfaces

PENDIENTE: wireframes de inicio, catálogo, detalle del libro, perfil y panel de administración. Guardar las imágenes en `docs/capturas`.

---

## 5. Planificación

El cronograma, el reparto de roles, los recursos y los riesgos están en [docs/planificacion/Planificacion.md](../planificacion/Planificacion.md).

PENDIENTE: insertar la imagen del diagrama de Gantt y las tablas.

---

## 6. Implementación

### 6.1 Stack tecnológico

| Capa | Tecnología | Por qué |
|---|---|---|
| Frontend | HTML5, CSS3, JavaScript | Estándares vistos en el ciclo |
| Estilos | Bootstrap 5 | Diseño responsive rápido y componentes accesibles |
| Backend | PHP 8.3 con Laravel 13 | Es el lenguaje de DWES y Laravel ya trae autenticación, validación, ORM y protección CSRF |
| Base de datos | MySQL 8 | Es la que se usa en el ciclo |
| Plantillas | Blade | Viene con Laravel y escapa el HTML para evitar XSS |
| Despliegue | Docker y XAMPP | Docker para tener el mismo entorno, XAMPP como alternativa sencilla |

### 6.2 Estructura del proyecto

Explicada en el [README](../../README.md#estructura-del-repositorio).

### 6.3 Librerías y frameworks

| Librería | Uso |
|---|---|
| laravel/framework | Framework principal |
| fakerphp/faker | Generar los 1000 libros y demás datos de prueba |
| phpunit/phpunit | Pruebas automáticas |
| Bootstrap 5 por CDN | Estilos y componentes |

### 6.4 Partes destacadas

PENDIENTE: explicar con fragmentos de código el middleware EsAdmin, la validación del LibroRequest, los cambios de estado del préstamo en PrestamoController y el archivo validacion.js.

---

## 7. Pruebas

### 7.1 Plan de pruebas

| Tipo | Qué se prueba | Cómo |
|---|---|---|
| Unitarias e integración | Registro, login, roles, CRUD de libros, flujo de préstamos | PHPUnit, carpeta `tests/Feature` |
| Rendimiento | Búsqueda sobre 1000 libros en menos de 1 segundo | `tests/Feature/RendimientoTest.php` |
| Usabilidad | Que un compañero sin explicaciones sepa registrarse, publicar y pedir un libro | Prueba con usuarios |
| Accesibilidad | Contraste, etiquetas, navegación con teclado | Lighthouse y WAVE |
| Seguridad | Acceso sin permisos, CSRF, inyección SQL, XSS | Tests y pruebas manuales |

### 7.2 Resultados y evidencias

PENDIENTE: captura de `php artisan test`, informe de Lighthouse y capturas de las pruebas manuales.

---

## 8. Despliegue

### 8.1 Entorno

PENDIENTE: indicar dónde está desplegada, en local con Docker o en un servidor remoto.

### 8.2 Configuración del servidor

PENDIENTE. Ver el [manual de instalación](../manuales/Manual_Instalacion.md).

### 8.3 Variables de entorno

Credenciales simuladas, no son las reales:

```
APP_NAME=BookSwap
APP_ENV=production
APP_DEBUG=false
APP_URL=https://bookswap.ejemplo.com
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=bookswap
DB_USERNAME=bookswap_user
DB_PASSWORD=********
```

---

## 9. Conclusión

PENDIENTE: objetivos cumplidos, dificultades, qué habéis aprendido y mejoras futuras. Algunas ideas de mejora: notificaciones por correo, chat entre usuarios, mapa con los libros cercanos, foto de portada.

---

## 10. Bibliografía

- Documentación de Laravel. https://laravel.com/docs
- Documentación de Bootstrap 5. https://getbootstrap.com/docs/5.3
- MDN Web Docs, validación de formularios. https://developer.mozilla.org/es/docs/Learn/Forms/Form_validation
- Pautas de accesibilidad WCAG 2.1. https://www.w3.org/TR/WCAG21
- Documentación de Mermaid. https://mermaid.js.org
- PENDIENTE: apuntes de clase y otras fuentes que uséis.

---

## 11. Anexos

### Anexo I · Enlaces del proyecto

| Qué | Enlace |
|---|---|
| Repositorio de GitHub con todo el proyecto | https://github.com/DanielRnc/BookSwap |
| Aplicación desplegada | PENDIENTE |
| Manual de instalación | https://github.com/DanielRnc/BookSwap/blob/main/docs/manuales/Manual_Instalacion.md |
| Manual de usuario | https://github.com/DanielRnc/BookSwap/blob/main/docs/manuales/Manual_Usuario.md |

**Scripts para crear e inicializar la base de datos:**

- Con Laravel: las migraciones están en `database/migrations` y los datos de prueba en `database/seeders/DatabaseSeeder.php`. Se ejecutan con `php artisan migrate --seed`.
- Sin Laravel: el script `database/scripts/bookswap.sql` crea la base de datos, las tablas y los usuarios de prueba. Se puede importar desde phpMyAdmin.

> Cuando los manuales estén en PDF hay que cambiar estos enlaces por los de los archivos PDF.
