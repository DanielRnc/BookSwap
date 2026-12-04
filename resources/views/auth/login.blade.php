@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h1 class="h3 mb-4">Iniciar sesión</h1>

        <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autocomplete="email" autofocus>
                <div class="invalid-feedback">Escribe un correo válido.</div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                <div class="invalid-feedback">La contraseña es obligatoria.</div>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" id="recordar" name="recordar" class="form-check-input">
                <label for="recordar" class="form-check-label">Recordarme</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>

        <p class="mt-3 text-center">¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
    </div>
</div>
@endsection
