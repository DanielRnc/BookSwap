<nav class="nav nav-pills mb-4" aria-label="Menú de administración">
    <a class="nav-link @if (request()->routeIs('admin.panel')) active @endif" href="{{ route('admin.panel') }}">Resumen</a>
    <a class="nav-link @if (request()->routeIs('admin.usuarios.*')) active @endif" href="{{ route('admin.usuarios.index') }}">Usuarios</a>
    <a class="nav-link @if (request()->routeIs('admin.libros')) active @endif" href="{{ route('admin.libros') }}">Libros</a>
    <a class="nav-link @if (request()->routeIs('admin.prestamos')) active @endif" href="{{ route('admin.prestamos') }}">Préstamos</a>
    <a class="nav-link @if (request()->routeIs('admin.comentarios')) active @endif" href="{{ route('admin.comentarios') }}">Comentarios</a>
</nav>
