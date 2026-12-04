@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<section class="p-4 p-md-5 mb-4 bg-light rounded-3 border">
    <h1 class="display-6 fw-bold">Dale una segunda vida a tus libros</h1>
    <p class="lead col-lg-8">
        BookSwap conecta a personas que quieren prestar o intercambiar libros en su zona.
        Ofrece los que ya has leído y pide los que te apetece leer, sin gastar dinero.
    </p>
    <a href="{{ route('libros.index') }}" class="btn btn-primary btn-lg">Ver catálogo</a>
    @guest
        <a href="{{ route('registro') }}" class="btn btn-outline-secondary btn-lg ms-2">Crear cuenta</a>
    @endguest
</section>

<section class="row text-center mb-4" aria-label="Cifras">
    <div class="col-6">
        <p class="h2 mb-0">{{ $totalLibros }}</p>
        <p class="text-muted">libros compartidos</p>
    </div>
    <div class="col-6">
        <p class="h2 mb-0">{{ $totalUsuarios }}</p>
        <p class="text-muted">usuarios</p>
    </div>
</section>

<section>
    <h2 class="h4 mb-3">Últimos libros añadidos</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
        @forelse ($ultimos as $libro)
            <div class="col">@include('partials.tarjeta-libro')</div>
        @empty
            <p>Todavía no hay libros.</p>
        @endforelse
    </div>
</section>
@endsection
