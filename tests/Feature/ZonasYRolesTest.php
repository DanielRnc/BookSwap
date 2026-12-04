<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZonasYRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_zona_publica_se_ve_sin_login(): void
    {
        $this->get('/')->assertOk();
        $this->get('/libros')->assertOk();
    }

    public function test_la_zona_privada_redirige_al_login(): void
    {
        $this->get('/perfil')->assertRedirect('/login');
        $this->get('/libros/create')->assertRedirect('/login');
    }

    public function test_un_usuario_normal_no_entra_al_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_un_admin_si_entra_al_panel(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertOk();
    }
}
