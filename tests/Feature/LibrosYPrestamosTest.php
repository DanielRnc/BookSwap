<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibrosYPrestamosTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_completo_de_un_libro(): void
    {
        $usuario = User::factory()->create();
        $datos = ['titulo' => 'El Quijote', 'autor' => 'Miguel de Cervantes', 'genero' => 'Novela'];

        $this->actingAs($usuario)->post('/libros', $datos)->assertRedirect();
        $libro = Libro::firstWhere('titulo', 'El Quijote');
        $this->assertSame($usuario->id, $libro->user_id);

        $this->get(route('libros.show', $libro))->assertOk()->assertSee('El Quijote');

        $this->put(route('libros.update', $libro), [...$datos, 'anio' => 1605])->assertRedirect();
        $this->assertEquals(1605, $libro->fresh()->anio);

        $this->delete(route('libros.destroy', $libro))->assertRedirect(route('perfil'));
        $this->assertModelMissing($libro);
    }

    public function test_nadie_edita_libros_de_otro_salvo_el_admin(): void
    {
        $libro = Libro::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('libros.destroy', $libro))->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('libros.destroy', $libro))->assertRedirect();
    }

    public function test_el_servidor_valida_los_datos_del_libro(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/libros', ['titulo' => '', 'autor' => 'X', 'genero' => 'Inventado'])
            ->assertSessionHasErrors(['titulo', 'autor', 'genero']);
    }

    public function test_flujo_de_prestamo_solicitar_aceptar_devolver(): void
    {
        $libro = Libro::factory()->create();
        $lector = User::factory()->create();

        $this->actingAs($lector)->post(route('prestamos.store', $libro), [
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addWeek()->toDateString(),
        ])->assertRedirect();

        $prestamo = $libro->prestamos()->first();
        $this->assertSame('pendiente', $prestamo->estado);

        // El solicitante no puede aceptarse a sí mismo
        $this->patch(route('prestamos.update', $prestamo), ['estado' => 'aceptado'])
            ->assertSessionHasErrors('estado');

        $this->actingAs($libro->propietario)
            ->patch(route('prestamos.update', $prestamo), ['estado' => 'aceptado']);
        $this->assertSame('prestado', $libro->fresh()->estado);

        $this->patch(route('prestamos.update', $prestamo), ['estado' => 'devuelto']);
        $this->assertSame('disponible', $libro->fresh()->estado);
    }

    public function test_no_puedes_pedir_tu_propio_libro(): void
    {
        $libro = Libro::factory()->create();

        $this->actingAs($libro->propietario)->post(route('prestamos.store', $libro), [
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addWeek()->toDateString(),
        ])->assertSessionHasErrors('prestamo');
    }
}
