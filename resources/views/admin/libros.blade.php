@extends('layouts.app')

@section('titulo', 'Libros')

@section('contenido')
<h1 class="h3 mb-3">Gestión de libros</h1>
@include('admin.menu')

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <caption class="visually-hidden">Todos los libros</caption>
        <thead><tr><th scope="col">Título</th><th scope="col">Autor</th><th scope="col">Propietario</th><th scope="col">Estado</th><th scope="col"><span class="visually-hidden">Acciones</span></th></tr></thead>
        <tbody>
            @foreach ($libros as $libro)
                <tr>
                    <td><a href="{{ route('libros.show', $libro) }}">{{ $libro->titulo }}</a></td>
                    <td>{{ $libro->autor }}</td>
                    <td>{{ $libro->propietario->name }}</td>
                    <td>{{ ucfirst($libro->estado) }}</td>
                    <td class="text-end d-flex gap-1 justify-content-end">
                        <a href="{{ route('libros.edit', $libro) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        <form method="POST" action="{{ route('libros.destroy', $libro) }}" data-confirmar="¿Borrar este libro?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $libros->links() }}
@endsection
