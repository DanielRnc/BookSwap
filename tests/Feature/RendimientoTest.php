<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Requisito de calidad: búsquedas sobre al menos 1000 registros en menos de 1 segundo en local.
 */
class RendimientoTest extends TestCase
{
    use RefreshDatabase;

    public function test_buscar_entre_1000_libros_tarda_menos_de_un_segundo(): void
    {
        $usuarios = User::factory(10)->create();
        Libro::factory(1000)->recycle($usuarios)->create();

        $inicio = microtime(true);
        $this->get('/libros?q=a&genero=Novela')->assertOk();
        $segundos = microtime(true) - $inicio;

        $this->assertLessThan(1.0, $segundos, "La búsqueda ha tardado {$segundos} s");
    }
}
