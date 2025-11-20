<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AltaUsuarios extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Ir al formulario de alta de usuario.
     */

    public function test_cargaFormularioAlta(): void
    {
        $response = $this->get('formularioAlta');

      //  $response->assertStatus(200);

        // Opcional: verificar la vista
        $response->assertViewIs('usuario.create');
    }
}
