<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_la_route_affiche_la_somme_de_deux_nombres(): void
    {
        $response = $this->get('/somme/3/5');

        $response->assertOk();
        $response->assertSee('3');
        $response->assertSee('5');
        $response->assertSee('8');
    }
}
