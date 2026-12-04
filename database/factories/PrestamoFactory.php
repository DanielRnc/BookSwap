<?php

namespace Database\Factories;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prestamo>
 */
class PrestamoFactory extends Factory
{
    protected $model = Prestamo::class;

    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('-2 months', '+1 month');

        return [
            'libro_id' => Libro::factory(),
            'solicitante_id' => User::factory(),
            'fecha_inicio' => $inicio,
            'fecha_fin' => (clone $inicio)->modify('+'.fake()->numberBetween(7, 30).' days'),
            'estado' => 'pendiente',
            'mensaje' => fake()->optional()->sentence(),
        ];
    }
}
