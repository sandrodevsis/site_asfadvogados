<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\SiteModule;
use App\Support\SiteMetrics;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        SiteMetrics::recordWelcomeVisit();

        $modules = SiteModule::query()
            ->published()
            ->ordered()
            ->get();

        $modulePayload = $modules
            ->mapWithKeys(fn (SiteModule $module) => [
                $module->slug => $module->toHomePayload(),
            ]);

        $articles = Article::query()
            ->published()
            ->ordered()
            ->get()
            ->map(fn (Article $article) => $article->toCardPayload())
            ->values()
            ->all();

        return Inertia::render('Welcome', [
            'modules' => $modulePayload,
            'moduleOrder' => $modules->pluck('slug')->values()->all(),
            'articles' => $articles,
        ]);
    }
}
