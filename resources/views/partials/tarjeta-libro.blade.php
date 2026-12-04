<article class="card h-100 shadow-sm">
    <div class="card-body">
        <span class="badge {{ $libro->estaDisponible() ? 'bg-success' : 'bg-secondary' }} mb-2">
            {{ $libro->estaDisponible() ? 'Disponible' : 'Prestado' }}
        </span>
        <h3 class="h6 card-title mb-1">
            <a href="{{ route('libros.show', $libro) }}" class="stretched-link text-decoration-none">{{ $libro->titulo }}</a>
        </h3>
        <p class="card-text small text-muted mb-1">{{ $libro->autor }}</p>
        <p class="card-text small mb-0">{{ $libro->genero }} · {{ $libro->propietario->ciudad ?? 'Sin ciudad' }}</p>
    </div>
</article>
