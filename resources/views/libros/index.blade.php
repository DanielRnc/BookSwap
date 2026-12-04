@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('contenido')
<h1 class="h3 mb-3">Catálogo de libros</h1>

<form method="GET" action="{{ route('libros.index') }}" class="row g-2 mb-4" role="search">
    <div class="col-md-6">
        <label for="q" class="visually-hidden">Buscar por título o autor</label>
        <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por título o autor">
    </div>
    <div class="col-md-4">
        <label for="genero" class="visually-hidden">Género</label>
        <select id="genero" name="genero" class="form-select">
            <option value="">Todos los géneros</option>
            @foreach ($generos as $g)
                <option value="{{ $g }}" @selected(request('genero') === $g)>{{ $g }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">Buscar</button>
    </div>
</form>

<p class="text-muted small" aria-live="polite">{{ $libros->total() }} resultados</p>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-4">
    @forelse ($libros as $libro)
        <div class="col">@include('partials.tarjeta-libro')</div>
    @empty
        <p>No se ha encontrado ningún libro.</p>
    @endforelse
</div>

{{ $libros->links() }}
@endsection
