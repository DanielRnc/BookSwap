<?php

namespace Database\Seeders;

use App\Models\Comentario;
use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba: 2 cuentas fijas, 30 usuarios, 1000 libros,
 * préstamos en todos los estados y comentarios.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Administrador',
            'email' => 'admin@bookswap.test',
            'password' => 'password',
        ]);

        $demo = User::factory()->create([
            'name' => 'Usuario Demo',
            'email' => 'usuario@bookswap.test',
            'password' => 'password',
        ]);

        $usuarios = User::factory(30)->create()->push($demo);

        // 1000 libros repartidos entre los usuarios, en bloques para no saturar la memoria
        foreach (range(1, 10) as $bloque) {
            Libro::factory(100)->recycle($usuarios)->create();
        }

        $libros = Libro::inRandomOrder()->limit(150)->get();

        foreach ($libros as $libro) {
            $solicitante = $usuarios->where('id', '!=', $libro->user_id)->random();
            $estado = fake()->randomElement(Prestamo::ESTADOS);

            Prestamo::factory()->create([
                'libro_id' => $libro->id,
                'solicitante_id' => $solicitante->id,
                'estado' => $estado,
            ]);

            if ($estado === 'aceptado') {
                $libro->update(['estado' => 'prestado']);
            }
        }

        foreach (Libro::inRandomOrder()->limit(200)->get() as $libro) {
            Comentario::factory()->create([
                'libro_id' => $libro->id,
                'user_id' => $usuarios->random()->id,
                'visible' => fake()->boolean(90),
            ]);
        }
    }
}
