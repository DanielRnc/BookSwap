@extends('layouts.app')

@section('titulo', 'Administración')

@section('contenido')
<h1 class="h3 mb-3">Panel de administración</h1>
@include('admin.menu')

@php
    $tarjetas = [
        ['Usuarios', $usuarios, route('admin.usuarios.index')],
        ['Libros', $libros, route('admin.libros')],
        ['Préstamos pendientes', $prestamosPendientes, route('admin.prestamos')],
        ['Comentarios ocultos', $comentariosOcultos, route('admin.comentarios')],
    ];
@endphp

<div class="row row-cols-2 row-cols-md-4 g-3">
    @foreach ($tarjetas as $t)
        <div class="col">
            <a href="{{ $t[2] }}" class="card text-decoration-none h-100">
                <div class="card-body">
                    <p class="h2 mb-0">{{ $t[1] }}</p>
                    <p class="text-muted mb-0">{{ $t[0] }}</p>
                </div>
            </a>
        </div>
    @endforeach
</div>
@endsection
