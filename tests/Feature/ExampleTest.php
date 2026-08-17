<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_a_successful_response()
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->has('modules.quem-somos')
                ->has('modules.socios')
                ->has('modules.areas')
                ->has('modules.valores')
                ->has('modules.equipe')
                ->has('modules.avaliacoes'));
    }
}
