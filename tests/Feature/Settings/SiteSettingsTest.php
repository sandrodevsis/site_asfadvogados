<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_visit_site_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('settings.site'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('configuracoes/Index')
                ->where('maintenance.is_active', false));
    }

    public function test_lawyer_cannot_visit_site_settings(): void
    {
        $user = User::factory()->profile(UserProfile::ADVOGADO)->create();

        $this->actingAs($user)
            ->get(route('settings.site'))
            ->assertForbidden();
    }

    public function test_guests_are_redirected_from_site_settings(): void
    {
        $this->get(route('settings.site'))->assertRedirect(route('login'));
    }
}
