@extends('layouts.app')

@php($editando = $libro->exists)

@section('titulo', $editando ? 'Editar libro' : 'Ofrecer libro')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4">{{ $editando ? 'Editar libro' : 'Ofrecer un libro' }}</h1>

        <form method="POST" action="{{ $editando ? route('libros.update', $libro) : route('libros.store') }}"
              class="needs-validation" novalidate>
            @csrf
            @if ($editando) @method('PUT') @endif

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $libro->titulo) }}"
                       class="form-control @error('titulo') is-invalid @enderror" required minlength="2" maxlength="200">
                <div class="invalid-feedback">El título es obligatorio.</div>
            </div>
            <div class="mb-3">
                <label for="autor" class="form-label">Autor</label>
                <input type="text" id="autor" name="autor" value="{{ old('autor', $libro->autor) }}"
                       class="form-control @error('autor') is-invalid @enderror" required minlength="2" maxlength="150">
                <div class="invalid-feedback">El autor es obligatorio.</div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="genero" class="form-label">Género</label>
                    <select id="genero" name="genero" class="form-select @error('genero') is-invalid @enderror" required>
                        <option value="">Elige uno</option>
                        @foreach ($generos as $g)
                            <option value="{{ $g }}" @selected(old('genero', $libro->genero) === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Elige un género.</div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="anio" class="form-label">Año</label>
                    <input type="number" id="anio" name="anio" value="{{ old('anio', $libro->anio) }}"
                           class="form-control @error('anio') is-invalid @enderror" min="1450" max="{{ date('Y') }}">
                    <div class="invalid-feedback">Año entre 1450 y {{ date('Y') }}.</div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $libro->isbn) }}"
                           class="form-control @error('isbn') is-invalid @enderror" pattern="[0-9\-]{10,17}">
                    <div class="invalid-feedback">Solo números y guiones.</div>
                </div>
            </div>
            <div class="mb-3">
                <label for="sinopsis" class="form-label">Sinopsis</label>
                <textarea id="sinopsis" name="sinopsis" rows="5" maxlength="2000"
                          class="form-control">{{ old('sinopsis', $libro->sinopsis) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">{{ $editando ? 'Guardar cambios' : 'Publicar libro' }}</button>
            <a href="{{ $editando ? route('libros.show', $libro) : route('perfil') }}" class="btn btn-link">Cancelar</a>
        </form>
    </div>
</div>
@endsection
