@extends('layouts.app')

@section('titulo', 'Registro')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <h1 class="h3 mb-4">Crear cuenta</h1>

        <form method="POST" action="{{ route('registro') }}" class="needs-validation" novalidate>
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100"
                       class="form-control @error('name') is-invalid @enderror" required autocomplete="name">
                <div class="invalid-feedback">El nombre es obligatorio.</div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                <div class="invalid-feedback">Escribe un correo válido.</div>
            </div>
            <div class="mb-3">
                <label for="ciudad" class="form-label">Ciudad <span class="text-muted small">opcional</span></label>
                <input type="text" id="ciudad" name="ciudad" value="{{ old('ciudad') }}" maxlength="100" class="form-control">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" id="password" name="password" minlength="8"
                       pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" aria-describedby="ayuda-password"
                       class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                <div id="ayuda-password" class="form-text">Mínimo 8 caracteres, con letras y números.</div>
                <div class="invalid-feedback">Mínimo 8 caracteres, con al menos una letra y un número.</div>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Repite la contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       data-igual-a="password" class="form-control" required autocomplete="new-password">
                <div class="invalid-feedback">Las contraseñas no coinciden.</div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Registrarme</button>
        </form>

        <p class="mt-3 text-center">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
    </div>
</div>
@endsection
