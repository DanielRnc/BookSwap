<?php

namespace Database\Factories;

use App\Models\Libro;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Libro>
 */
class LibroFactory extends Factory
{
    protected $model = Libro::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'titulo' => rtrim(fake()->unique()->sentence(fake()->numberBetween(2, 5)), '.'),
            'autor' => fake()->name(),
            'isbn' => fake()->unique()->isbn13(),
            'genero' => fake()->randomElement(Libro::GENEROS),
            'anio' => fake()->numberBetween(1950, 2026),
            'estado' => 'disponible',
            'sinopsis' => fake()->paragraph(3),
        ];
    }
}
