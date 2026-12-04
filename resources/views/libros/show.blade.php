@extends('layouts.app')

@section('titulo', $libro->titulo)

@section('contenido')
<nav aria-label="Ruta de navegación">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('libros.index') }}">Catálogo</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $libro->titulo }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <h1 class="h3">{{ $libro->titulo }}</h1>
        <p class="lead mb-2">{{ $libro->autor }}</p>
        <span class="badge {{ $libro->estaDisponible() ? 'bg-success' : 'bg-secondary' }}">
            {{ $libro->estaDisponible() ? 'Disponible' : 'Prestado' }}
        </span>

        <dl class="row mt-3">
            <dt class="col-sm-3">Género</dt><dd class="col-sm-9">{{ $libro->genero }}</dd>
            <dt class="col-sm-3">Año</dt><dd class="col-sm-9">{{ $libro->anio ?? 'Desconocido' }}</dd>
            <dt class="col-sm-3">ISBN</dt><dd class="col-sm-9">{{ $libro->isbn ?? 'Sin ISBN' }}</dd>
            <dt class="col-sm-3">Lo ofrece</dt><dd class="col-sm-9">{{ $libro->propietario->name }} · {{ $libro->propietario->ciudad ?? 'Sin ciudad' }}</dd>
        </dl>

        @if ($libro->sinopsis)
            <h2 class="h5">Sinopsis</h2>
            <p>{{ $libro->sinopsis }}</p>
        @endif

        @auth
            @if (auth()->id() === $libro->user_id || auth()->user()->esAdmin())
                <div class="d-flex gap-2 mb-4">
                    <a href="{{ route('libros.edit', $libro) }}" class="btn btn-outline-primary">Editar</a>
                    <form method="POST" action="{{ route('libros.destroy', $libro) }}" data-confirmar="¿Seguro que quieres borrar este libro?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Borrar</button>
                    </form>
                </div>
            @endif
        @endauth

        <section class="mt-4">
            <h2 class="h5">Opiniones ({{ $libro->comentarios->count() }})</h2>
            @forelse ($libro->comentarios as $comentario)
                <div class="border rounded p-2 mb-2">
                    <p class="mb-1 small fw-semibold">
                        {{ $comentario->autor->name }}
                        @if ($comentario->valoracion)
                            <span aria-label="{{ $comentario->valoracion }} de 5 estrellas">{{ str_repeat('★', $comentario->valoracion) }}</span>
                        @endif
                    </p>
                    <p class="mb-0">{{ $comentario->texto }}</p>
                </div>
            @empty
                <p class="text-muted">Nadie ha opinado todavía.</p>
            @endforelse

            @auth
                <form method="POST" action="{{ route('comentarios.store', $libro) }}" class="needs-validation mt-3" novalidate>
                    @csrf
                    <div class="mb-2">
                        <label for="texto" class="form-label">Tu opinión</label>
                        <textarea id="texto" name="texto" rows="3" class="form-control" required minlength="3" maxlength="1000">{{ old('texto') }}</textarea>
                        <div class="invalid-feedback">Escribe al menos 3 caracteres.</div>
                    </div>
                    <div class="mb-2">
                        <label for="valoracion" class="form-label">Valoración</label>
                        <select id="valoracion" name="valoracion" class="form-select w-auto">
                            <option value="">Sin valoración</option>
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }} estrellas</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary">Publicar</button>
                </form>
            @endauth
        </section>
    </div>

    <aside class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 card-title">Pedir prestado</h2>
                @guest
                    <p><a href="{{ route('login') }}">Inicia sesión</a> para pedir este libro.</p>
                @else
                    @if (auth()->id() === $libro->user_id)
                        <p class="text-muted mb-0">Este libro es tuyo.</p>
                    @elseif (! $libro->estaDisponible())
                        <p class="text-muted mb-0">Ahora mismo está prestado.</p>
                    @else
                        <form method="POST" action="{{ route('prestamos.store', $libro) }}" class="needs-validation" novalidate>
                            @csrf
                            <div class="mb-2">
                                <label for="fecha_inicio" class="form-label">Desde</label>
                                <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" required
                                       min="{{ now()->toDateString() }}" value="{{ old('fecha_inicio') }}">
                                <div class="invalid-feedback">Elige una fecha a partir de hoy.</div>
                            </div>
                            <div class="mb-2">
                                <label for="fecha_fin" class="form-label">Hasta</label>
                                <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" required
                                       data-despues-de="fecha_inicio" value="{{ old('fecha_fin') }}">
                                <div class="invalid-feedback">Tiene que ser después de la fecha de inicio.</div>
                            </div>
                            <div class="mb-2">
                                <label for="mensaje" class="form-label">Mensaje al propietario</label>
                                <textarea id="mensaje" name="mensaje" rows="2" maxlength="500" class="form-control">{{ old('mensaje') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Solicitar préstamo</button>
                        </form>
                    @endif
                @endguest
            </div>
        </div>
    </aside>
</div>
@endsection
