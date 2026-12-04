<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends Model
{
    use HasFactory;

    protected $table = 'libros';

    public const GENEROS = [
        'Novela', 'Fantasía', 'Ciencia ficción', 'Misterio', 'Romántica',
        'Historia', 'Ensayo', 'Poesía', 'Infantil', 'Cómic', 'Informática', 'Otros',
    ];

    protected $fillable = ['titulo', 'autor', 'isbn', 'genero', 'anio', 'sinopsis', 'estado'];

    public function propietario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function prestamos(): HasMany
    {
        return $this->hasMany(Prestamo::class);
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }

    public function estaDisponible(): bool
    {
        return $this->estado === 'disponible';
    }

    /** Búsqueda por título o autor y filtro por género */
    public function scopeBuscar(Builder $query, ?string $texto, ?string $genero): Builder
    {
        return $query
            ->when($texto, function (Builder $q) use ($texto) {
                $q->where(function (Builder $q) use ($texto) {
                    $q->where('titulo', 'like', $texto.'%')
                        ->orWhere('autor', 'like', $texto.'%');
                });
            })
            ->when($genero, fn (Builder $q) => $q->where('genero', $genero));
    }
}
