<?php

namespace Tests\Feature\Content;

use App\Models\SiteModule;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteReviewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_edit_avaliacoes_section(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();

        $this->actingAs($user)
            ->get(route('content.site.edit', $module))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/Avaliacoes')
                ->where('av.slug', 'avaliacoes')
                ->where('av.eyebrow', 'PROVA SOCIAL')
                ->where('av.reviews.0.name', 'João Vitor'));
    }

    public function test_administrator_can_open_review_edit_page(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('content.site-reviews.edit', 1))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/AvaliacoesItem')
                ->where('item.id', 1)
                ->where('item.order', 1)
                ->where('item.is_enabled', true)
                ->where('item.name', 'João Vitor'));
    }

    public function test_administrator_can_update_a_review(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site-reviews.update', 1), [
                'name' => 'João Vitor Silva',
                'text' => 'Texto atualizado da avaliação.',
                'stars' => 5,
                'order' => 1,
                'is_enabled' => true,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site-reviews.edit', 1));

        $module = SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();

        $this->assertSame('João Vitor Silva', $module->content['reviews'][0]['name']);
        $this->assertSame('Texto atualizado da avaliação.', $module->content['reviews'][0]['text']);
        $this->assertSame(5, $module->content['reviews'][0]['stars']);
    }

    public function test_administrator_can_change_review_order(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site-reviews.update', 1), [
                'name' => 'João Vitor',
                'text' => 'Texto da avaliação.',
                'stars' => 5,
                'order' => 3,
                'is_enabled' => true,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site-reviews.edit', 3));

        $module = SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();
        $reviews = $module->content['reviews'];

        $this->assertSame('Juciara Mota', $reviews[0]['name']);
        $this->assertSame('Luí Campos', $reviews[1]['name']);
        $this->assertSame('João Vitor', $reviews[2]['name']);
    }

    public function test_administrator_can_add_a_review(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('content.site-reviews.store'), [
                'name' => 'Cliente Novo',
                'text' => 'Excelente atendimento do início ao fim.',
                'stars' => 4,
                'is_enabled' => true,
            ])
            ->assertSessionHasNoErrors();

        $module = SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();

        $this->assertCount(6, $module->content['reviews']);
        $this->assertSame('Cliente Novo', $module->content['reviews'][5]['name']);
        $this->assertSame(4, $module->content['reviews'][5]['stars']);
        $this->assertTrue($module->content['reviews'][5]['is_enabled']);
    }

    public function test_administrator_can_disable_a_review(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('content.site-reviews.update', 1), [
                'name' => 'João Vitor',
                'text' => 'Texto da avaliação.',
                'stars' => 5,
                'order' => 1,
                'is_enabled' => false,
            ])
            ->assertSessionHasNoErrors();

        $module = SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();

        $this->assertFalse($module->content['reviews'][0]['is_enabled']);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->where('modules.avaliacoes.content.reviews.0.name', 'Juciara Mota')
                ->missing('modules.avaliacoes.content.reviews.4'));
    }

    public function test_administrator_can_update_avaliacoes_section(): void
    {
        $admin = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('content.site.update', $module), [
                'eyebrow' => 'DEPOIMENTOS',
                'title' => 'O que nossos clientes dizem.',
                'google_label' => 'Ver no Google →',
                'google_url' => 'https://www.google.com.br/',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site.edit', $module));

        $module->refresh();

        $this->assertSame('DEPOIMENTOS', $module->eyebrow);
        $this->assertSame('O que nossos clientes dizem.', $module->heading);
        $this->assertSame('Ver no Google →', $module->content['google_label']);
        $this->assertSame('João Vitor', $module->content['reviews'][0]['name']);
    }

    public function test_lawyer_cannot_edit_reviews(): void
    {
        $user = User::factory()->profile(UserProfile::ADVOGADO)->create();

        $this->actingAs($user)
            ->get(route('content.site-reviews.edit', 1))
            ->assertForbidden();
    }
}
