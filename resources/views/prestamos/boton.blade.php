<form method="POST" action="{{ route('prestamos.update', $prestamo) }}">
    @csrf @method('PATCH')
    <input type="hidden" name="estado" value="{{ $estado }}">
    <button type="submit" class="btn {{ $clase }}">{{ $texto }}</button>
</form>
