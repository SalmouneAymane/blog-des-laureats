<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_page_returns_php_and_laravel_versions(): void
    {
        $response = $this->get('/hello');

        $response
            ->assertOk()
            ->assertSee('Blog des Lauréats — Hello World')
            ->assertSee(PHP_VERSION)
            ->assertSee(app()->version());
    }
}
