<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; // Para assertSessionHas
use Illuminate\Foundation\Testing\RefreshDatabase;

class CrearUsuarioTest extends TestCase
{
    // Prueba para ir al formulario de alta de usuario.

    public function test_cargaFormularioAlta(): void
    {
         // Simula una solicitud HTTP GET a la ruta 'formularioAlta'
        $response = $this->get('/formularioAlta');

        // Verifica la respuesta sea correcta.
        $response->assertStatus(200);

        // se debe de ver la vista usuario.create (formulario)
        $response->assertViewIs('usuario.create');
    }

    // prueba para dar de alta un usuario con datos correcto.
    public function test_creacionUsuario(): void
    {
        // Simula una solicitud HTTP POST al método store
        $response = $this->post('/usuario', [
            'nombre' => 'Ana',
            'email' => 'ana@ana.es',
            'password' => 'Frut@1234',
        ]);

        // Verifica que la operación se haya realizado correctamente (redirección a la página de inicio)
        $response->assertStatus(200)->assertViewIs('home');

        // Verifica que se haya creado un nuevo usuario en la base de datos
        $this->assertDatabaseHas('usuarios', [
            'Nombre' => 'Ana',
            'email' => 'ana@ana.es',
        ]);
    }

    // prueba de alta un usuario que daría error.

    public function test_creacionUsuarioConDatosInvalidos(): void
    {
        // Simula una solicitud HTTP POST al método store con datos inválidos
        $response = $this->post('/usuario', [
            'nombre' => 'Elena',
            'email' => 'elena@elena.es',
            'password' => 'Verdura',
        ]);

        // Verifica que la operación no se haya realizado correctamente (redirección a la misma página)
        $response->assertStatus(302)->assertRedirect('/store');

        // Verifica que se haya mostrado un mensaje de error sobre el campo de correo electrónico
        $response->assertSessionHasErrors('email');
    }
}
