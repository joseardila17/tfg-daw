<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * La página de inicio carga correctamente.
     *
     * Usa la base de datos de pruebas (sportify_test), que se recrea sola.
     */
    public function test_la_pagina_de_inicio_responde_correctamente(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * La página de acceso carga correctamente.
     */
    public function test_la_pagina_de_acceso_responde_correctamente(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
}
