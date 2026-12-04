@extends('layouts.app')

@section('titulo', 'Mi perfil')

@section('contenido')
<h1 class="h3">Hola, {{ $usuario->name }}</h1>
<p class="text-muted">{{ $usuario->email }} · {{ $usuario->ciudad ?? 'Sin ciudad' }} · Rol: {{ $usuario->role }}</p>

<section class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Mis libros ({{ $misLibros->count() }})</h2>
        <a href="{{ route('libros.create') }}" class="btn btn-sm btn-primary">Ofrecer libro</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <caption class="visually-hidden">Libros que ofrezco</caption>
            <thead><tr><th scope="col">Título</th><th scope="col">Autor</th><th scope="col">Estado</th><th scope="col"><span class="visually-hidden">Acciones</span></th></tr></thead>
            <tbody>
                @forelse ($misLibros as $libro)
                    <tr>
                        <td><a href="{{ route('libros.show', $libro) }}">{{ $libro->titulo }}</a></td>
                        <td>{{ $libro->autor }}</td>
                        <td>{{ ucfirst($libro->estado) }}</td>
                        <td class="text-end"><a href="{{ route('libros.edit', $libro) }}" class="btn btn-sm btn-outline-secondary">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4">Aún no has ofrecido ningún libro.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="row g-4 mt-2">
    <section class="col-lg-6">
        <h2 class="h5">Solicitudes que he hecho</h2>
        <ul class="list-group">
            @forelse ($pedidos as $p)
                <li class="list-group-item d-flex justify-content-between">
                    <a href="{{ route('prestamos.show', $p) }}">{{ $p->libro->titulo }}</a>
                    <span class="badge bg-info text-dark">{{ ucfirst($p->estado) }}</span>
                </li>
            @empty
                <li class="list-group-item">No has pedido ningún libro.</li>
            @endforelse
        </ul>
    </section>
    <section class="col-lg-6">
        <h2 class="h5">Solicitudes de mis libros</h2>
        <ul class="list-group">
            @forelse ($recibidos as $p)
                <li class="list-group-item d-flex justify-content-between">
                    <a href="{{ route('prestamos.show', $p) }}">{{ $p->libro->titulo }} · {{ $p->solicitante->name }}</a>
                    <span class="badge bg-info text-dark">{{ ucfirst($p->estado) }}</span>
                </li>
            @empty
                <li class="list-group-item">Nadie ha pedido tus libros todavía.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
