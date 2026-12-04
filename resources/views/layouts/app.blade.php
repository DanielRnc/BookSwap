<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="BookSwap: intercambia y presta libros con gente de tu zona.">
    <title>@yield('titulo', 'Inicio') · BookSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    {{-- Accesibilidad: enlace para saltar directamente al contenido con el teclado --}}
    <a href="#contenido" class="visually-hidden-focusable btn btn-warning m-2">Saltar al contenido</a>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-bookswap" aria-label="Menú principal">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('inicio') }}">📚 BookSwap</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                        aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('libros.index') }}">Catálogo</a></li>
                        @auth
                            <li class="nav-item"><a class="nav-link" href="{{ route('libros.create') }}">Ofrecer libro</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('perfil') }}">Mi perfil</a></li>
                            @if (auth()->user()->esAdmin())
                                <li class="nav-item"><a class="nav-link" href="{{ route('admin.panel') }}">Administración</a></li>
                            @endif
                        @endauth
                    </ul>
                    <ul class="navbar-nav">
                        @guest
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a></li>
                            <li class="nav-item"><a class="btn btn-light btn-sm ms-lg-2 mt-1" href="{{ route('registro') }}">Registrarse</a></li>
                        @else
                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-light btn-sm mt-1">Cerrar sesión ({{ auth()->user()->name }})</button>
                                </form>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="contenido" class="container py-4 flex-grow-1">
        @include('partials.mensajes')
        @yield('contenido')
    </main>

    <footer class="bg-light py-3 mt-auto border-top">
        <div class="container small text-muted">
            BookSwap · Proyecto Intermodular 2º DAW · IES Juan Bosco · {{ date('Y') }}
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/validacion.js') }}"></script>
</body>
</html>
