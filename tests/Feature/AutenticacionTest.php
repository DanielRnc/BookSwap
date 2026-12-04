<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visitante_puede_registrarse_y_queda_como_usuario_estandar(): void
    {
        $respuesta = $this->post('/registro', [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
            'role' => 'admin', // intento de colarse como admin, debe ignorarse
        ]);

        $respuesta->assertRedirect(route('perfil'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ana@example.com', 'role' => 'usuario']);
    }

    public function test_el_registro_rechaza_correo_duplicado_y_contrasena_debil(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        $this->post('/registro', [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'password' => '123',
            'password_confirmation' => '123',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_correcto_e_incorrecto(): void
    {
        $usuario = User::factory()->create(['password' => 'secreto123']);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'mala'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $usuario->email, 'password' => 'secreto123'])
            ->assertRedirect(route('perfil'));
        $this->assertAuthenticatedAs($usuario);
    }
}
