<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Inertia\Inertia;
use Inertia\Response;

class ArticlesController extends Controller
{
    public function __invoke(): Response
    {
        $articles = Article::query()
            ->published()
            ->ordered()
            ->get()
            ->map(fn (Article $article) => $article->toPublicPayload())
            ->values()
            ->all();

        return Inertia::render('Artigos', [
            'articles' => $articles,
        ]);
    }
}
