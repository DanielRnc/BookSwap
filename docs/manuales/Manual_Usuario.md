# Manual de usuario de BookSwap

## 1. ¿Qué es BookSwap?

BookSwap es una web para prestar libros entre particulares. Publicas los libros que tienes en casa, buscas los de otras personas y les pides que te los dejen unos días.

## 2. Roles y permisos

| Acción | Visitante | Usuario | Administrador |
|---|:-:|:-:|:-:|
| Ver inicio, catálogo y detalle de libros | ✔ | ✔ | ✔ |
| Buscar libros | ✔ | ✔ | ✔ |
| Registrarse e iniciar sesión | ✔ | | |
| Publicar, editar y borrar sus libros | | ✔ | ✔ |
| Pedir libros prestados | | ✔ | ✔ |
| Aceptar o rechazar solicitudes de sus libros | | ✔ | ✔ |
| Comentar y valorar libros | | ✔ | ✔ |
| Ver su perfil | | ✔ | ✔ |
| Gestionar usuarios y cambiar roles | | | ✔ |
| Editar o borrar cualquier libro o préstamo | | | ✔ |
| Moderar comentarios | | | ✔ |

## 3. Guía de uso

PENDIENTE: añadir una captura en cada apartado. Guardarlas en `docs/capturas`.

### 3.1 Registrarse

1. Pulsa **Registrarse** arriba a la derecha.
2. Rellena nombre, correo, ciudad y contraseña. La contraseña necesita al menos 8 caracteres con letras y números.
3. Pulsa **Registrarme**. Entrarás directamente a tu perfil.

Si algún dato está mal, el campo se marca en rojo y aparece un mensaje debajo.

### 3.2 Iniciar y cerrar sesión

Pulsa **Iniciar sesión**, escribe tu correo y contraseña y pulsa **Entrar**. Marca **Recordarme** si no quieres volver a escribirla. Para salir pulsa **Cerrar sesión**.

Después de 5 intentos fallidos hay que esperar un minuto.

### 3.3 Buscar libros

En **Catálogo** escribe el principio del título o del autor, elige un género si quieres y pulsa **Buscar**. Cada tarjeta indica si el libro está disponible o prestado.

### 3.4 Publicar un libro

1. Pulsa **Ofrecer libro**.
2. Rellena título, autor y género. Año, ISBN y sinopsis son opcionales.
3. Pulsa **Publicar libro**.

Para cambiarlo o borrarlo, entra en el libro y pulsa **Editar** o **Borrar**.

### 3.5 Pedir un libro prestado

1. Entra en el libro que te interesa.
2. En el cuadro **Pedir prestado** elige desde qué día y hasta qué día lo quieres y escribe un mensaje si quieres.
3. Pulsa **Solicitar préstamo**.

La solicitud queda **pendiente** hasta que el propietario responda. Mientras esté pendiente puedes cancelarla o borrarla.

### 3.6 Responder a una solicitud

En **Mi perfil**, apartado **Solicitudes de mis libros**, abre la solicitud y pulsa **Aceptar** o **Rechazar**. Al aceptar, el libro pasa a prestado. Cuando te lo devuelvan pulsa **Marcar como devuelto** y vuelve a estar disponible.

### 3.7 Comentar un libro

Debajo del detalle del libro escribe tu opinión, elige una valoración de 1 a 5 estrellas y pulsa **Publicar**.

### 3.8 Panel de administración

Solo lo ven los administradores, en el enlace **Administración** del menú.

- **Resumen:** número de usuarios, libros, préstamos pendientes y comentarios ocultos.
- **Usuarios:** buscar usuarios, cambiarles el rol o borrarlos. Al borrar un usuario se borran también sus libros.
- **Libros y Préstamos:** ver, editar o borrar cualquiera.
- **Comentarios:** ocultar los que no sean apropiados, volver a mostrarlos o borrarlos.

## 4. Casos prácticos

**Caso 1 · Ana quiere leer un libro sin comprarlo.**
Ana se registra, busca «La sombra del viento» en el catálogo, ve que está disponible y lo pide del 10 al 24 de enero. Luis, el propietario, recibe la solicitud en su perfil y la acepta. Quedan para darse el libro. Cuando Ana se lo devuelve, Luis lo marca como devuelto.

**Caso 2 · Pedro tiene libros que ya no lee.**
Pedro se registra y publica cinco libros desde **Ofrecer libro**. Desde su perfil ve cuáles le piden y responde a cada solicitud.

**Caso 3 · El administrador modera un comentario.**
Un usuario deja un comentario ofensivo. El administrador entra en **Administración**, **Comentarios**, y lo oculta. Deja de verse en la ficha del libro pero sigue guardado por si hay que revisarlo.

## 5. Preguntas frecuentes

**¿Cuesta dinero?**
No, la plataforma es gratuita.

**¿Cómo quedo con la otra persona para darle el libro?**
Usad el mensaje de la solicitud para poneros de acuerdo.

**¿Puedo pedir mi propio libro?**
No, la web no lo permite.

**¿Por qué no puedo pedir un libro?**
Porque ya está prestado o porque ya tienes una solicitud pendiente para ese libro.

**¿Puedo cambiar las fechas de una solicitud?**
No. Cancélala y haz una nueva.

**He olvidado la contraseña.**
De momento hay que pedir al administrador que la restablezca. PENDIENTE si se añade recuperación por correo.

## 6. Resolución de incidencias

| Mensaje o problema | Qué hacer |
|---|---|
| El correo o la contraseña no son correctos | Revisa que no tengas mayúsculas activadas |
| Too Many Attempts | Espera un minuto y vuelve a intentarlo |
| El correo ya está en uso | Ese correo ya tiene cuenta, inicia sesión |
| 403 · No tienes permiso | Estás intentando entrar en algo que no es tuyo o en el panel sin ser administrador |
| 419 · Página caducada | Recarga la página y vuelve a enviar el formulario |
