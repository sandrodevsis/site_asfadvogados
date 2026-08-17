<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Content\SaveArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $articles = Article::query()
            ->with('creator:id,name')
            ->ordered()
            ->get()
            ->map(fn (Article $article) => $article->toAdminListPayload())
            ->values()
            ->all();

        return Inertia::render('conteudo/Artigos', [
            'articles' => $articles,
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        return Inertia::render('conteudo/ArtigoItem', [
            'article' => null,
            'maxOrder' => Article::query()->count() + 1,
        ]);
    }

    public function store(SaveArticleRequest $request): RedirectResponse
    {
        $data = $this->payloadFromRequest($request);
        $data['created_by'] = $request->user()->id;
        $data['sort_order'] = (int) ($request->validated('sort_order') ?? Article::query()->count() + 1);

        $article = DB::transaction(function () use ($data) {
            $article = Article::query()->create($data);
            $this->normalizeOrders($article->id, $article->sort_order);

            return $article->fresh();
        });

        $message = 'Artigo criado.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.articles.edit', $article)->with('status', $message);
    }

    public function edit(Request $request, Article $article): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $article->load('creator:id,name');

        return Inertia::render('conteudo/ArtigoItem', [
            'article' => $article->toAdminForm(),
            'maxOrder' => Article::query()->count(),
        ]);
    }

    public function update(SaveArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $this->payloadFromRequest($request, $article);
        $data['sort_order'] = (int) ($request->validated('sort_order') ?? $article->sort_order);

        DB::transaction(function () use ($article, $data) {
            $article->update($data);
            $this->normalizeOrders($article->id, (int) $data['sort_order']);
        });

        $message = 'Artigo atualizado.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.articles.edit', $article)->with('status', $message);
    }

    public function destroy(Request $request, Article $article): RedirectResponse
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $article->delete();
        $this->renumberAll();

        $message = 'Artigo removido.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.articles.index')->with('status', $message);
    }

    /**
     * @return array{
     *     slug: string,
     *     tag: string,
     *     title: string,
     *     excerpt: string,
     *     body: string,
     *     disabled_at: \Illuminate\Support\Carbon|null
     * }
     */
    protected function payloadFromRequest(SaveArticleRequest $request, ?Article $article = null): array
    {
        $validated = $request->validated();
        $title = $validated['title'];
        $slug = $validated['slug'] ?? null;

        return [
            'title' => $title,
            'slug' => is_string($slug) && $slug !== ''
                ? $slug
                : Article::uniqueSlug($title, $article?->id),
            'tag' => $validated['tag'],
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'],
            'disabled_at' => $validated['is_enabled']
                ? null
                : ($article?->disabled_at ?? now()),
        ];
    }

    protected function normalizeOrders(int $articleId, int $desiredOrder): void
    {
        $articles = Article::query()->ordered()->get();
        $moving = $articles->firstWhere('id', $articleId);

        if (! $moving) {
            return;
        }

        $others = $articles->where('id', '!=', $articleId)->values();
        $desiredOrder = max(1, min($desiredOrder, $others->count() + 1));
        $others->splice($desiredOrder - 1, 0, [$moving]);

        foreach ($others->values() as $index => $item) {
            /** @var Article $item */
            if ($item->sort_order !== $index + 1) {
                $item->forceFill(['sort_order' => $index + 1])->saveQuietly();
            }
        }
    }

    protected function renumberAll(): void
    {
        Article::query()
            ->ordered()
            ->get()
            ->each(function (Article $article, int $index): void {
                $order = $index + 1;

                if ($article->sort_order !== $order) {
                    $article->forceFill(['sort_order' => $order])->saveQuietly();
                }
            });
    }
}
