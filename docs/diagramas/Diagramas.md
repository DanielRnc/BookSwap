# Diagramas de BookSwap

GitHub dibuja estos diagramas automáticamente porque están escritos en Mermaid.
Para la memoria en PDF se pueden exportar como imagen desde https://mermaid.live

## Modelo entidad-relación

```mermaid
erDiagram
    USERS ||--o{ LIBROS : ofrece
    USERS ||--o{ PRESTAMOS : solicita
    LIBROS ||--o{ PRESTAMOS : tiene
    USERS ||--o{ COMENTARIOS : escribe
    LIBROS ||--o{ COMENTARIOS : recibe

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin o usuario"
        string ciudad
    }
    LIBROS {
        bigint id PK
        bigint user_id FK
        string titulo
        string autor
        string isbn UK
        string genero
        smallint anio
        enum estado "disponible o prestado"
        text sinopsis
    }
    PRESTAMOS {
        bigint id PK
        bigint libro_id FK
        bigint solicitante_id FK
        date fecha_inicio
        date fecha_fin
        enum estado "pendiente, aceptado, rechazado, devuelto, cancelado"
        string mensaje
    }
    COMENTARIOS {
        bigint id PK
        bigint libro_id FK
        bigint user_id FK
        string texto
        tinyint valoracion
        boolean visible
    }
```

## Casos de uso

```mermaid
flowchart LR
    V[Visitante]
    U[Usuario registrado]
    A[Administrador]

    V --> CU1[Ver inicio y catálogo]
    V --> CU2[Buscar libros]
    V --> CU3[Ver detalle de un libro]
    V --> CU4[Registrarse]
    V --> CU5[Iniciar sesión]

    U --> CU6[Publicar, editar y borrar sus libros]
    U --> CU7[Solicitar un préstamo]
    U --> CU8[Aceptar, rechazar o marcar devuelto]
    U --> CU9[Cancelar su solicitud]
    U --> CU10[Comentar y valorar libros]
    U --> CU11[Ver su perfil]

    A --> CU12[Gestionar usuarios y roles]
    A --> CU13[Gestionar todos los libros y préstamos]
    A --> CU14[Moderar comentarios]
```

El usuario registrado puede hacer todo lo del visitante y el administrador todo lo del usuario.

## Diagrama de clases

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string role
        +string ciudad
        +esAdmin() bool
        +libros()
        +prestamosSolicitados()
        +comentarios()
    }
    class Libro {
        +int id
        +string titulo
        +string autor
        +string isbn
        +string genero
        +int anio
        +string estado
        +estaDisponible() bool
        +scopeBuscar()
    }
    class Prestamo {
        +int id
        +date fecha_inicio
        +date fecha_fin
        +string estado
        +string mensaje
    }
    class Comentario {
        +int id
        +string texto
        +int valoracion
        +bool visible
    }
    User "1" --> "*" Libro : propietario
    User "1" --> "*" Prestamo : solicitante
    Libro "1" --> "*" Prestamo
    Libro "1" --> "*" Comentario
    User "1" --> "*" Comentario : autor
```

## Diagrama de secuencia: solicitar y aceptar un préstamo

```mermaid
sequenceDiagram
    actor L as Lector
    actor P as Propietario
    participant W as Navegador
    participant C as PrestamoController
    participant BD as MySQL

    L->>W: Rellena fechas y pulsa Solicitar
    W->>W: validacion.js comprueba las fechas
    W->>C: POST /libros/{id}/prestamos
    C->>C: Valida datos y que el libro esté disponible
    C->>BD: INSERT préstamo pendiente
    C-->>W: Redirige al detalle del préstamo
    P->>W: Abre la solicitud y pulsa Aceptar
    W->>C: PATCH /prestamos/{id} estado=aceptado
    C->>C: Comprueba que es el propietario
    C->>BD: UPDATE préstamo aceptado y libro prestado
    C-->>W: Mensaje Préstamo actualizado
```

## Estados de un préstamo

```mermaid
stateDiagram-v2
    [*] --> pendiente : el lector lo solicita
    pendiente --> aceptado : el propietario acepta
    pendiente --> rechazado : el propietario rechaza
    pendiente --> cancelado : el lector cancela
    aceptado --> devuelto : el propietario lo recibe
    rechazado --> [*]
    cancelado --> [*]
    devuelto --> [*]
```

## Arquitectura

```mermaid
flowchart TB
    N[Navegador: HTML, CSS, Bootstrap, validacion.js] -->|HTTP| R[routes/web.php]
    R --> M[Middleware: auth, guest, admin, throttle]
    M --> CT[Controladores]
    CT --> MD[Modelos Eloquent]
    MD --> DB[(MySQL)]
    CT --> V[Vistas Blade]
    V --> N
```

Es una arquitectura cliente-servidor con el patrón MVC de Laravel: las rutas reciben la petición, los middleware comprueban permisos, el controlador valida y usa los modelos, y la vista Blade genera el HTML.
