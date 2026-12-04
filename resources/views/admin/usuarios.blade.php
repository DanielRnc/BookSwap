@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
<h1 class="h3 mb-3">Gestión de usuarios</h1>
@include('admin.menu')

<form method="GET" class="mb-3 d-flex gap-2" role="search">
    <label for="q" class="visually-hidden">Buscar usuario</label>
    <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nombre o correo">
    <button class="btn btn-primary">Buscar</button>
</form>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <caption class="visually-hidden">Usuarios registrados</caption>
        <thead>
            <tr><th scope="col">Nombre</th><th scope="col">Correo</th><th scope="col">Libros</th><th scope="col">Rol</th><th scope="col"><span class="visually-hidden">Acciones</span></th></tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->libros_count }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.usuarios.update', $u) }}" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <label for="role-{{ $u->id }}" class="visually-hidden">Rol de {{ $u->name }}</label>
                            <select id="role-{{ $u->id }}" name="role" class="form-select form-select-sm w-auto">
                                <option value="usuario" @selected($u->role === 'usuario')>Usuario</option>
                                <option value="admin" @selected($u->role === 'admin')>Admin</option>
                            </select>
                            <button class="btn btn-sm btn-outline-primary">Guardar</button>
                        </form>
                    </td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.usuarios.destroy', $u) }}" data-confirmar="¿Borrar a {{ $u->name }} y todos sus libros?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $usuarios->links() }}
@endsection
