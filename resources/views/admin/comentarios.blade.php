@extends('layouts.app')

@section('titulo', 'Moderación')

@section('contenido')
<h1 class="h3 mb-3">Moderación de comentarios</h1>
@include('admin.menu')

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <caption class="visually-hidden">Comentarios de los usuarios</caption>
        <thead><tr><th scope="col">Libro</th><th scope="col">Autor</th><th scope="col">Comentario</th><th scope="col">Visible</th><th scope="col"><span class="visually-hidden">Acciones</span></th></tr></thead>
        <tbody>
            @foreach ($comentarios as $c)
                <tr @class(['table-warning' => ! $c->visible])>
                    <td><a href="{{ route('libros.show', $c->libro) }}">{{ $c->libro->titulo }}</a></td>
                    <td>{{ $c->autor->name }}</td>
                    <td>{{ $c->texto }}</td>
                    <td>{{ $c->visible ? 'Sí' : 'No' }}</td>
                    <td class="text-end d-flex gap-1 justify-content-end">
                        <form method="POST" action="{{ route('admin.comentarios.alternar', $c) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-warning">{{ $c->visible ? 'Ocultar' : 'Mostrar' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.comentarios.destroy', $c) }}" data-confirmar="¿Borrar este comentario?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $comentarios->links() }}
@endsection
