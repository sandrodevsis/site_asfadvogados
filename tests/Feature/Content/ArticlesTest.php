<?php

namespace Tests\Feature\Content;

use App\Models\Article;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticlesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_artigos_page_lists_published_articles(): void
    {
        $admin = User::factory()->create();

        Article::query()->create([
            'slug' => 'taf',
            'tag' => 'Concursos',
            'title' => 'Reprovei no TAF. Dá para reverter?',
            'excerpt' => 'Resumo do TAF.',
            'body' => "Primeiro parágrafo.\n\n✓ Orientação importante: grave o TAF.",
            'sort_order' => 1,
            'created_by' => $admin->id,
            'disabled_at' => null,
        ]);

        Article::query()->create([
            'slug' => 'oculto',
            'tag' => 'Interno',
            'title' => 'Artigo desabilitado',
            'excerpt' => 'Não deve aparecer.',
            'body' => 'Conteúdo oculto.',
            'sort_order' => 2,
            'created_by' => $admin->id,
            'disabled_at' => now(),
        ]);

        $this->get(route('artigos'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Artigos')
                ->has('articles', 1)
                ->where('articles.0.slug', 'taf')
                ->where('articles.0.paragraphs.0', 'Primeiro parágrafo.')
                ->where('articles.0.paragraphs.1', '✓ Orientação importante: grave o TAF.'));

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->has('articles', 1)
                ->where('articles.0.slug', 'taf')
                ->where('articles.0.title', 'Reprovei no TAF. Dá para reverter?'));
    }

    public function test_administrator_can_create_article(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('content.articles.store'), [
                'title' => 'Novo artigo jurídico',
                'slug' => 'novo-artigo',
                'tag' => 'Empresarial',
                'excerpt' => 'Resumo curto do artigo.',
                'body' => "Parágrafo um.\n\nParágrafo dois.",
                'sort_order' => 1,
                'is_enabled' => true,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $article = Article::query()->where('slug', 'novo-artigo')->firstOrFail();

        $this->assertSame('Novo artigo jurídico', $article->title);
        $this->assertSame($admin->id, $article->created_by);
        $this->assertNull($article->disabled_at);
        $this->assertSame(1, $article->sort_order);
    }

    public function test_administrator_can_disable_article_with_timestamp(): void
    {
        $admin = User::factory()->create();
        $article = Article::query()->create([
            'slug' => 'recurso',
            'tag' => 'Concursos',
            'title' => 'Recurso administrativo',
            'excerpt' => 'Resumo.',
            'body' => 'Corpo do artigo.',
            'sort_order' => 1,
            'created_by' => $admin->id,
            'disabled_at' => null,
        ]);

        $this->actingAs($admin)
            ->put(route('content.articles.update', $article), [
                'title' => 'Recurso administrativo',
                'slug' => 'recurso',
                'tag' => 'Concursos',
                'excerpt' => 'Resumo.',
                'body' => 'Corpo do artigo.',
                'sort_order' => 1,
                'is_enabled' => false,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.articles.edit', $article));

        $article->refresh();

        $this->assertNotNull($article->disabled_at);
        $this->assertFalse($article->isEnabled());
    }

    public function test_administrator_can_open_edit_page_with_creator_metadata(): void
    {
        $admin = User::factory()->create(['name' => 'Admin ASF']);
        $article = Article::query()->create([
            'slug' => 'dividas',
            'tag' => 'Empresarial',
            'title' => 'Dívidas bancárias',
            'excerpt' => 'Resumo.',
            'body' => 'Corpo.',
            'sort_order' => 1,
            'created_by' => $admin->id,
            'disabled_at' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('content.articles.edit', $article))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/ArtigoItem')
                ->where('article.slug', 'dividas')
                ->where('article.creator.name', 'Admin ASF')
                ->where('article.is_enabled', true));
    }

    public function test_non_admin_cannot_manage_articles(): void
    {
        $user = User::factory()->profile(UserProfile::ADVOGADO)->create();

        $this->actingAs($user)
            ->get(route('content.articles.create'))
            ->assertForbidden();
    }
}
