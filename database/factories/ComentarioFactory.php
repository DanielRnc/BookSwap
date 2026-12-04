<?php

namespace Database\Factories;

use App\Models\Comentario;
use App\Models\Libro;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comentario>
 */
class ComentarioFactory extends Factory
{
    protected $model = Comentario::class;

    public function definition(): array
    {
        return [
            'libro_id' => Libro::factory(),
            'user_id' => User::factory(),
            'texto' => fake()->sentences(2, true),
            'valoracion' => fake()->numberBetween(1, 5),
            'visible' => true,
        ];
    }
}
