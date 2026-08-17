<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_administrators_can_visit_the_dashboard()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Dashboard')
                ->has('users')
                ->has('stats', 4)
                ->where('stats.0.label', 'VISITAS (30 DIAS)')
                ->where('stats.1.label', 'LOGINS (30 DIAS)')
                ->where('stats.2.label', 'USUÁRIOS LOGADOS')
                ->where('stats.3.label', 'USUÁRIOS ATIVOS'));
    }

    public function test_developers_can_visit_the_dashboard(): void
    {
        $user = User::factory()->profile(UserProfile::DESENVOLVEDOR)->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Dashboard'));
    }

    public function test_clients_can_visit_the_client_dashboard(): void
    {
        $user = User::factory()->profile(UserProfile::CLIENTE)->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('dashboard/Cliente'));
    }

    public function test_team_profiles_can_visit_the_team_dashboard(): void
    {
        foreach ([
            UserProfile::VENDEDOR,
            UserProfile::ADVOGADO,
            UserProfile::MARKETING,
            UserProfile::GESTOR,
        ] as $slug) {
            $user = User::factory()->profile($slug)->create();

            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertInertia(fn ($page) => $page->component('dashboard/Equipe'));
        }
    }
}
