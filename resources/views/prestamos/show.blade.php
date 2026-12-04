@extends('layouts.app')

@section('titulo', 'Préstamo')

@php($esPropietario = auth()->id() === $prestamo->libro->user_id || auth()->user()->esAdmin())
@php($esSolicitante = auth()->id() === $prestamo->solicitante_id)

@section('contenido')
<h1 class="h3">Préstamo de «{{ $prestamo->libro->titulo }}»</h1>

<dl class="row mt-3">
    <dt class="col-sm-3">Estado</dt><dd class="col-sm-9"><span class="badge bg-info text-dark">{{ ucfirst($prestamo->estado) }}</span></dd>
    <dt class="col-sm-3">Propietario</dt><dd class="col-sm-9">{{ $prestamo->libro->propietario->name }}</dd>
    <dt class="col-sm-3">Solicitante</dt><dd class="col-sm-9">{{ $prestamo->solicitante->name }}</dd>
    <dt class="col-sm-3">Fechas</dt><dd class="col-sm-9">{{ $prestamo->fecha_inicio->format('d/m/Y') }} a {{ $prestamo->fecha_fin->format('d/m/Y') }}</dd>
    @if ($prestamo->mensaje)
        <dt class="col-sm-3">Mensaje</dt><dd class="col-sm-9">{{ $prestamo->mensaje }}</dd>
    @endif
</dl>

<div class="d-flex flex-wrap gap-2">
    @if ($esPropietario && $prestamo->estado === 'pendiente')
        @include('prestamos.boton', ['estado' => 'aceptado', 'texto' => 'Aceptar', 'clase' => 'btn-success'])
        @include('prestamos.boton', ['estado' => 'rechazado', 'texto' => 'Rechazar', 'clase' => 'btn-outline-danger'])
    @endif
    @if ($esPropietario && $prestamo->estado === 'aceptado')
        @include('prestamos.boton', ['estado' => 'devuelto', 'texto' => 'Marcar como devuelto', 'clase' => 'btn-primary'])
    @endif
    @if ($esSolicitante && $prestamo->estado === 'pendiente')
        @include('prestamos.boton', ['estado' => 'cancelado', 'texto' => 'Cancelar solicitud', 'clase' => 'btn-outline-secondary'])
        <form method="POST" action="{{ route('prestamos.destroy', $prestamo) }}" data-confirmar="¿Borrar la solicitud?">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Borrar solicitud</button>
        </form>
    @endif
</div>

<p class="mt-4"><a href="{{ route('perfil') }}">Volver a mi perfil</a></p>
@endsection
