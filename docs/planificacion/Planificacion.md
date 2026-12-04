# Planificación de BookSwap

## Cronograma

Las fechas de noviembre son las que marca el calendario del profesorado. Las de diciembre en adelante son una propuesta y hay que ajustarlas cuando se publiquen las fechas oficiales de entrega y defensa.

```mermaid
gantt
    title BookSwap · Proyecto Intermodular 2º DAW
    dateFormat YYYY-MM-DD
    axisFormat %d/%m

    section Análisis
    Grupo e ideas                      :done, a1, 2026-10-30, 2026-11-06
    Introducción y justificación       :done, a2, 2026-11-06, 2026-11-13
    Requisitos funcionales y no func.  :done, a3, 2026-11-06, 2026-11-20

    section Planificación
    Roles, recursos y riesgos          :done, p1, 2026-11-13, 2026-11-20
    Diagrama de Gantt                  :done, p2, 2026-11-20, 2026-11-27
    Repositorio Git y README           :done, p3, 2026-11-20, 2026-11-27

    section Diseño
    Modelo E-R y diagramas UML         :d1, 2026-12-04, 2026-12-18
    Wireframes y prototipo             :d2, 2026-12-04, 2026-12-18

    section Implementación
    Autenticación y roles              :i1, 2026-12-11, 2027-01-08
    CRUD de libros y búsqueda          :i2, 2026-12-18, 2027-01-15
    CRUD de préstamos                  :i3, 2027-01-08, 2027-01-29
    Panel de administración            :i4, 2027-01-15, 2027-02-05
    Comentarios y moderación           :i5, 2027-01-29, 2027-02-12

    section Calidad
    Pruebas automáticas                :q1, 2027-01-15, 2027-02-19
    Accesibilidad y rendimiento        :q2, 2027-02-05, 2027-02-19

    section Entrega
    Despliegue                         :e1, 2027-02-12, 2027-02-26
    Memoria y manuales                 :e2, 2027-01-08, 2027-02-26
    Presentación y defensa             :milestone, e3, 2027-03-05, 0d
```

## Roles del equipo

| Rol | Persona | Responsabilidades |
|---|---|---|
| Coordinación | PENDIENTE | Reparte tareas, revisa pull requests y controla las fechas |
| Backend | PENDIENTE | Controladores, modelos, validación en servidor |
| Base de datos | PENDIENTE | Migraciones, seeders, script SQL, rendimiento de las consultas |
| Frontend | PENDIENTE | Vistas, diseño responsive, validación en cliente, accesibilidad |
| Calidad y despliegue | PENDIENTE | Tests, Docker, servidor, manuales |

Todos programan; el rol indica quién responde de cada parte.

## Recursos

**Humanos:** 5 personas, unas 6 horas a la semana cada una entre clase y casa.

**Técnicos:**

| Recurso | Uso |
|---|---|
| VS Code | Editor |
| PHP 8.3, Composer, Laravel 13 | Backend |
| MySQL 8 o MariaDB con XAMPP | Base de datos |
| Docker Desktop | Despliegue local igual para todos |
| GitHub | Repositorio, pull requests y tablero de tareas |
| Bootstrap 5 | Diseño responsive |
| Mermaid y draw.io | Diagramas |
| Figma o papel | Wireframes |

## Riesgos y medidas

| Riesgo | Probabilidad | Impacto | Medida |
|---|---|---|---|
| Alguien deja de trabajar o se retrasa | Media | Alto | Tareas pequeñas en GitHub con responsable y fecha; revisión semanal |
| Conflictos al juntar código en Git | Alta | Medio | Una rama por funcionalidad, pull requests a `dev` y hacer `pull` antes de empezar |
| Diferencias de entorno entre ordenadores | Alta | Medio | Docker y el mismo `.env.example` para todos |
| Pérdida de código | Baja | Alto | Todo subido a GitHub al terminar cada sesión |
| Falta de tiempo por las prácticas en empresa | Alta | Alto | Tener la funcionalidad mínima terminada antes de las prácticas |
| Fallos de seguridad | Media | Alto | Validación en servidor, CSRF, contraseñas cifradas, control de roles y tests |
| Búsqueda lenta con muchos datos | Baja | Medio | Índices en título, autor y género y test de rendimiento con 1000 libros |
