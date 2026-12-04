@extends('layouts.app')

@section('titulo', 'Préstamos')

@section('contenido')
<h1 class="h3 mb-3">Gestión de préstamos</h1>
@include('admin.menu')

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <caption class="visually-hidden">Todos los préstamos</caption>
        <thead><tr><th scope="col">Libro</th><th scope="col">Solicitante</th><th scope="col">Fechas</th><th scope="col">Estado</th><th scope="col"><span class="visually-hidden">Acciones</span></th></tr></thead>
        <tbody>
            @foreach ($prestamos as $p)
                <tr>
                    <td>{{ $p->libro->titulo }}</td>
                    <td>{{ $p->solicitante->name }}</td>
                    <td>{{ $p->fecha_inicio->format('d/m/Y') }} a {{ $p->fecha_fin->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($p->estado) }}</td>
                    <td class="text-end d-flex gap-1 justify-content-end">
                        <a href="{{ route('prestamos.show', $p) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                        <form method="POST" action="{{ route('prestamos.destroy', $p) }}" data-confirmar="¿Borrar este préstamo?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $prestamos->links() }}
@endsection
