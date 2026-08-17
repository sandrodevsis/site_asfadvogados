<?php

namespace Tests\Feature\Content;

use App\Models\SiteMaintenance;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_enable_maintenance_with_justification(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('content.site.maintenance.enable'), [
                'justification' => 'Atualização de conteúdo e ajustes de segurança.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('site_maintenances', [
            'user_id' => $user->id,
            'justification' => 'Atualização de conteúdo e ajustes de segurança.',
            'disabled_at' => null,
        ]);

        $this->assertTrue(SiteMaintenance::isActive());
    }

    public function test_enable_requires_justification(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('content.site.maintenance.enable'), [
                'justification' => '',
            ])
            ->assertSessionHasErrors('justification');
    }

    public function test_administrator_can_disable_maintenance(): void
    {
        $user = User::factory()->create();

        $maintenance = SiteMaintenance::query()->create([
            'user_id' => $user->id,
            'enabled_at' => now()->subHour(),
            'justification' => 'Manutenção programada',
            'disabled_at' => null,
        ]);

        $this->actingAs($user)
            ->delete(route('content.site.maintenance.disable'))
            ->assertRedirect();

        $maintenance->refresh();

        $this->assertNotNull($maintenance->disabled_at);
        $this->assertFalse(SiteMaintenance::isActive());
    }

    public function test_guests_are_redirected_to_maintenance_page_when_active(): void
    {
        $user = User::factory()->create();

        SiteMaintenance::query()->create([
            'user_id' => $user->id,
            'enabled_at' => now(),
            'justification' => 'Site em manutenção',
            'disabled_at' => null,
        ]);

        $this->get(route('home'))
            ->assertRedirect(route('manutencao'));

        $this->get(route('artigos'))
            ->assertRedirect(route('manutencao'));

        $this->get(route('manutencao'))
            ->assertOk();
    }

    public function test_administrators_can_still_access_home_during_maintenance(): void
    {
        $user = User::factory()->create();

        SiteMaintenance::query()->create([
            'user_id' => $user->id,
            'enabled_at' => now(),
            'justification' => 'Site em manutenção',
            'disabled_at' => null,
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertRedirect(route('manutencao'));

        $this->actingAs($user)
            ->get(route('content.site.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('manutencao'))
            ->assertOk();
    }

    public function test_team_cannot_toggle_maintenance(): void
    {
        $user = User::factory()->profile(UserProfile::ADVOGADO)->create();

        $this->actingAs($user)
            ->post(route('content.site.maintenance.enable'), [
                'justification' => 'Tentativa sem permissão',
            ])
            ->assertForbidden();
    }
}
