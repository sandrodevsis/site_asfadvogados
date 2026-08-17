<?php

namespace Tests\Feature\Content;

use App\Models\SiteModule;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteValuesTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_edit_valores_section(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'valores')->firstOrFail();

        $this->actingAs($user)
            ->get(route('content.site.edit', $module))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/Valores')
                ->where('vl.slug', 'valores')
                ->where('vl.eyebrow', 'VALORES INEGOCIÁVEIS')
                ->where('vl.items.0.title', 'Transparência'));
    }

    public function test_administrator_can_open_value_edit_page(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('content.site-values.edit', 1))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/ValoresItem')
                ->where('item.id', 1)
                ->where('item.order', 1)
                ->where('item.title', 'Transparência'));
    }

    public function test_administrator_can_update_a_value(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site-values.update', 1), [
                'title' => 'Transparência total',
                'text' => 'Texto atualizado do valor.',
                'order' => 1,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site-values.edit', 1));

        $module = SiteModule::query()->where('slug', 'valores')->firstOrFail();

        $this->assertSame('Transparência total', $module->content['items'][0]['title']);
        $this->assertSame('Texto atualizado do valor.', $module->content['items'][0]['text']);
        $this->assertSame('01', $module->content['items'][0]['num']);
    }

    public function test_administrator_can_change_value_order(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site-values.update', 1), [
                'title' => 'Transparência',
                'text' => 'Texto da transparência.',
                'order' => 3,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site-values.edit', 3));

        $module = SiteModule::query()->where('slug', 'valores')->firstOrFail();

        $this->assertSame('Acolhimento', $module->content['items'][0]['title']);
        $this->assertSame('Atendimento', $module->content['items'][1]['title']);
        $this->assertSame('Transparência', $module->content['items'][2]['title']);
        $this->assertSame('03', $module->content['items'][2]['num']);
    }

    public function test_administrator_can_add_a_value(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('content.site-values.store'), [
                'title' => 'Excelência',
                'text' => 'Buscamos excelência em cada atendimento.',
            ])
            ->assertSessionHasNoErrors();

        $module = SiteModule::query()->where('slug', 'valores')->firstOrFail();

        $this->assertCount(6, $module->content['items']);
        $this->assertSame('Excelência', $module->content['items'][5]['title']);
        $this->assertSame('06', $module->content['items'][5]['num']);
    }

    public function test_administrator_can_add_a_value_in_a_specific_order(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('content.site-values.store'), [
                'title' => 'Excelência',
                'text' => 'Buscamos excelência em cada atendimento.',
                'order' => 1,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site-values.edit', 1));

        $module = SiteModule::query()->where('slug', 'valores')->firstOrFail();

        $this->assertSame('Excelência', $module->content['items'][0]['title']);
        $this->assertSame('01', $module->content['items'][0]['num']);
        $this->assertSame('Transparência', $module->content['items'][1]['title']);
        $this->assertSame('02', $module->content['items'][1]['num']);
    }

    public function test_administrator_can_update_valores_section(): void
    {
        $admin = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'valores')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('content.site.update', $module), [
                'eyebrow' => 'NOSSOS VALORES',
                'title' => 'O que nos guia em cada atendimento.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site.edit', $module));

        $module->refresh();

        $this->assertSame('NOSSOS VALORES', $module->eyebrow);
        $this->assertSame('O que nos guia em cada atendimento.', $module->heading);
        $this->assertSame('Transparência', $module->content['items'][0]['title']);
    }

    public function test_lawyer_cannot_edit_values(): void
    {
        $user = User::factory()->profile(UserProfile::ADVOGADO)->create();

        $this->actingAs($user)
            ->get(route('content.site-values.edit', 1))
            ->assertForbidden();
    }
}
