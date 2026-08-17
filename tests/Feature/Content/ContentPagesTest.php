<?php

namespace Tests\Feature\Content;

use App\Models\SiteModule;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_content_pages(): void
    {
        $this->get(route('content.site.index'))->assertRedirect(route('login'));
        $this->get(route('content.articles.index'))->assertRedirect(route('login'));
    }

    public function test_administrators_can_visit_content_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('content.site.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/Site')
                ->has('modules', 6)
                ->missing('maintenance')
                ->where('modules.0.title', 'Quem Somos')
                ->where('modules.1.title', 'Sócios')
                ->where('modules.2.title', 'Área de Atuação')
                ->where('modules.3.title', 'Valores')
                ->where('modules.4.title', 'Nosso time')
                ->where('modules.5.title', 'Avaliações'));

        $this->actingAs($user)
            ->get(route('content.articles.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('conteudo/Artigos'));
    }

    public function test_developers_can_visit_content_pages(): void
    {
        $user = User::factory()->profile(UserProfile::DESENVOLVEDOR)->create();

        $this->actingAs($user)
            ->get(route('content.site.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('content.articles.index'))
            ->assertOk();
    }

    public function test_other_profiles_cannot_visit_content_pages(): void
    {
        $user = User::factory()->profile(UserProfile::ADVOGADO)->create();

        $this->actingAs($user)
            ->get(route('content.site.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('content.articles.index'))
            ->assertForbidden();
    }

    public function test_legacy_dashboard_sections_redirect_to_content_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard', ['section' => 'site']))
            ->assertRedirect(route('content.site.index'));

        $this->actingAs($user)
            ->get(route('dashboard', ['section' => 'articles']))
            ->assertRedirect(route('content.articles.index'));

        $this->actingAs($user)
            ->get(route('dashboard', ['section' => 'users']))
            ->assertRedirect(route('users.index'));
    }

    public function test_administrator_can_edit_quem_somos(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'quem-somos')->firstOrFail();

        $this->actingAs($user)
            ->get(route('content.site.edit', $module))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/QuemSomos')
                ->where('qs.slug', 'quem-somos')
                ->where('qs.eyebrow', 'QUEM SOMOS')
                ->where('qs.stat1Value', '24')
                ->where('qs.stat1Label', 'Estados atendidos'));
    }

    public function test_administrator_can_update_quem_somos(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'quem-somos')->firstOrFail();

        $this->actingAs($user)
            ->put(route('content.site.update', $module), [
                'eyebrow' => 'QUEM SOMOS',
                'title' => "Um escritório,\nduas causas.",
                'body' => "Texto atualizado do quem somos.\n\nSegundo parágrafo da seção.",
                'stat1Value' => '24',
                'stat1Label' => 'Estados atendidos',
                'stat2Value' => '3.000+',
                'stat2Label' => 'Clientes atendidos',
                'stat3Value' => '2',
                'stat3Label' => 'Áreas de atuação nacional',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site.edit', $module));

        $module->refresh();

        $this->assertSame('Texto atualizado do quem somos.', $module->content['paragraphs'][0]);
        $this->assertSame('24', $module->content['stat1Value']);
        $this->assertSame("Um escritório,\nduas causas.", $module->heading);
    }

    public function test_home_page_shows_updated_quem_somos_from_database(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'quem-somos')->firstOrFail();

        $this->actingAs($user)
            ->put(route('content.site.update', $module), [
                'eyebrow' => 'NOSSO ESCRITÓRIO',
                'title' => "Título salvo\nno banco.",
                'body' => "Parágrafo salvo no banco.\n\nSegundo parágrafo salvo.",
                'stat1Value' => '99',
                'stat1Label' => 'Casos ativos',
                'stat2Value' => '15',
                'stat2Label' => 'Anos de experiência',
                'stat3Value' => '4',
                'stat3Label' => 'Unidades',
            ])
            ->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->where('modules.quem-somos.eyebrow', 'NOSSO ESCRITÓRIO')
                ->where('modules.quem-somos.heading', "Título salvo\nno banco.")
                ->where('modules.quem-somos.content.paragraphs.0', 'Parágrafo salvo no banco.')
                ->where('modules.quem-somos.content.paragraphs.1', 'Segundo parágrafo salvo.')
                ->where('modules.quem-somos.content.stats.0.value', '99')
                ->where('modules.quem-somos.content.stats.0.label', 'Casos ativos')
                ->where('modules.quem-somos.content.stats.1.value', '15')
                ->where('modules.quem-somos.content.stats.2.value', '4'));
    }

    public function test_administrator_can_edit_socios(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'socios')->firstOrFail();

        $this->actingAs($user)
            ->get(route('content.site.edit', $module))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/Socios')
                ->where('sc.slug', 'socios')
                ->where('sc.eyebrow', 'SÓCIOS FUNDADORES')
                ->where('sc.title', 'Quem lidera o escritório.')
                ->where('sc.partners.0.name', 'Silas Adauto')
                ->where('sc.partners.0.side', 'Foto à esquerda')
                ->where('sc.partners.1.name', 'Nayara França')
                ->where('sc.partners.1.side', 'Foto à direita'));
    }

    public function test_administrator_can_update_socios(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'socios')->firstOrFail();

        $this->actingAs($user)
            ->put(route('content.site.update', $module), [
                'eyebrow' => 'SÓCIOS FUNDADORES',
                'title' => 'Quem lidera o escritório.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site.edit', $module));

        $module->refresh();

        $this->assertSame('Quem lidera o escritório.', $module->heading);
        $this->assertArrayNotHasKey('partners', $module->content ?? []);
    }

    public function test_home_page_shows_partners_from_users(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->where('modules.socios.content.partners.0.name', 'Silas Adauto')
                ->where('modules.socios.content.partners.0.role', 'SÓCIO-FUNDADOR')
                ->where('modules.socios.content.partners.1.name', 'Nayara França')
                ->where('modules.equipe.content.members.0.name', 'Silas Adauto')
                ->where('modules.equipe.content.members.2.name', 'Bruno Gabriel'));
    }

    public function test_unpublished_module_is_hidden_from_the_home_page(): void
    {
        SiteModule::query()->where('slug', 'valores')->update(['is_published' => false]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->has('modules', 5)
                ->has('modules.quem-somos')
                ->missing('modules.valores'));
    }
}
