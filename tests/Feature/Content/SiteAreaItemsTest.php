<?php

namespace Tests\Feature\Content;

use App\Models\SiteModule;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteAreaItemsTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_edit_areas_section(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'areas')->firstOrFail();

        $this->actingAs($user)
            ->get(route('content.site.edit', $module))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/Areas')
                ->where('ar.slug', 'areas')
                ->where('ar.eyebrow', 'ÁREAS DE ATUAÇÃO')
                ->where('tab', 'concursos')
                ->where('ar.tabs.concursos.items.0.title', 'Recurso administrativo'));
    }

    public function test_administrator_can_open_area_card_edit_page(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('content.site-area-items.edit', ['tab' => 'concursos', 'item' => 1]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/AreasItem')
                ->where('tab', 'concursos')
                ->where('item.id', 1)
                ->where('item.order', 1)
                ->where('item.is_enabled', true)
                ->where('item.title', 'Recurso administrativo'));
    }

    public function test_administrator_can_update_an_area_card(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site-area-items.update', ['tab' => 'concursos', 'item' => 1]), [
                'title' => 'Recurso administrativo atualizado',
                'desc' => 'Descrição atualizada do card.',
                'order' => 1,
                'is_enabled' => true,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site-area-items.edit', ['tab' => 'concursos', 'item' => 1]));

        $module = SiteModule::query()->where('slug', 'areas')->firstOrFail();

        $this->assertSame('Recurso administrativo atualizado', $module->content['tabs']['concursos']['items'][0]['title']);
        $this->assertSame('Descrição atualizada do card.', $module->content['tabs']['concursos']['items'][0]['desc']);
        $this->assertSame('01', $module->content['tabs']['concursos']['items'][0]['num']);
    }

    public function test_administrator_can_change_area_card_order(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site-area-items.update', ['tab' => 'concursos', 'item' => 1]), [
                'title' => 'Recurso administrativo',
                'desc' => 'Texto do recurso.',
                'order' => 3,
                'is_enabled' => true,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site-area-items.edit', ['tab' => 'concursos', 'item' => 3]));

        $module = SiteModule::query()->where('slug', 'areas')->firstOrFail();
        $items = $module->content['tabs']['concursos']['items'];

        $this->assertSame('Processos judiciais', $items[0]['title']);
        $this->assertSame('Prova objetiva', $items[1]['title']);
        $this->assertSame('Recurso administrativo', $items[2]['title']);
        $this->assertSame('03', $items[2]['num']);
    }

    public function test_administrator_can_add_an_area_card(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('content.site-area-items.store', 'concursos'), [
                'title' => 'Novo serviço',
                'desc' => 'Descrição do novo serviço.',
                'is_enabled' => true,
            ])
            ->assertSessionHasNoErrors();

        $module = SiteModule::query()->where('slug', 'areas')->firstOrFail();
        $items = $module->content['tabs']['concursos']['items'];

        $this->assertCount(13, $items);
        $this->assertSame('Novo serviço', $items[12]['title']);
        $this->assertSame('13', $items[12]['num']);
        $this->assertTrue($items[12]['is_enabled']);
    }

    public function test_administrator_can_disable_an_area_card(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site-area-items.update', ['tab' => 'concursos', 'item' => 1]), [
                'title' => 'Recurso administrativo',
                'desc' => 'Texto do recurso.',
                'order' => 1,
                'is_enabled' => false,
            ])
            ->assertSessionHasNoErrors();

        $module = SiteModule::query()->where('slug', 'areas')->firstOrFail();

        $this->assertFalse($module->content['tabs']['concursos']['items'][0]['is_enabled']);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->where('modules.areas.content.tabs.concursos.items.0.title', 'Processos judiciais')
                ->missing('modules.areas.content.tabs.concursos.items.11'));
    }

    public function test_administrator_can_update_areas_section(): void
    {
        $admin = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'areas')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('content.site.update', $module), [
                'eyebrow' => 'NOSSAS ÁREAS',
                'title' => 'Atuação técnica em cada fase.',
                'coming_soon' => 'Direito Militar — em breve',
                'tabs' => [
                    'concursos' => [
                        'label' => 'Concursos',
                        'tagline' => 'Frase atualizada de concursos.',
                        'cta' => 'Quero saber mais sobre Concursos →',
                        'area_label' => 'Concursos',
                    ],
                    'servidores' => [
                        'label' => 'Servidores Públicos',
                        'tagline' => 'Seu cargo não pode virar estatística. Vamos defendê-lo com técnica.',
                        'cta' => 'Quero saber mais sobre Servidores Públicos →',
                        'area_label' => 'Servidores Públicos',
                    ],
                    'empresarial' => [
                        'label' => 'Direito Empresarial',
                        'tagline' => 'Crise não impede crescimento — quando há estratégia jurídica por trás.',
                        'cta' => 'Quero saber mais sobre Direito Empresarial →',
                        'area_label' => 'Direito Empresarial',
                    ],
                ],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site.edit', $module));

        $module->refresh();

        $this->assertSame('NOSSAS ÁREAS', $module->eyebrow);
        $this->assertSame('Atuação técnica em cada fase.', $module->heading);
        $this->assertSame('Frase atualizada de concursos.', $module->content['tabs']['concursos']['tagline']);
        $this->assertSame('Recurso administrativo', $module->content['tabs']['concursos']['items'][0]['title']);
    }

    public function test_lawyer_cannot_edit_area_cards(): void
    {
        $user = User::factory()->profile(UserProfile::ADVOGADO)->create();

        $this->actingAs($user)
            ->get(route('content.site-area-items.edit', ['tab' => 'concursos', 'item' => 1]))
            ->assertForbidden();
    }
}
