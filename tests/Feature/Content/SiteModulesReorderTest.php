<?php

namespace Tests\Feature\Content;

use App\Models\SiteModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteModulesReorderTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_reorder_site_modules(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site.reorder'), [
                'slugs' => [
                    'avaliacoes',
                    'quem-somos',
                    'socios',
                    'areas',
                    'valores',
                    'equipe',
                ],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(1, SiteModule::query()->where('slug', 'avaliacoes')->value('sort_order'));
        $this->assertSame(2, SiteModule::query()->where('slug', 'quem-somos')->value('sort_order'));
        $this->assertSame(6, SiteModule::query()->where('slug', 'equipe')->value('sort_order'));

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->where('moduleOrder.0', 'avaliacoes')
                ->where('moduleOrder.1', 'quem-somos')
                ->where('moduleOrder.5', 'equipe'));
    }

    public function test_site_index_exposes_sort_order(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('content.site.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/Site')
                ->where('modules.0.slug', 'quem-somos')
                ->where('modules.0.sort_order', 1)
                ->where('modules.5.slug', 'avaliacoes')
                ->where('modules.5.sort_order', 6));
    }

    public function test_administrator_can_change_section_sort_order_from_edit_page(): void
    {
        $admin = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('content.site.sort-order', $module), [
                'sort_order' => 1,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(1, $module->fresh()->sort_order);
        $this->assertSame(2, SiteModule::query()->where('slug', 'quem-somos')->value('sort_order'));
    }
}
