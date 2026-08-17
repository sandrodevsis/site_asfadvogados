<?php

namespace App\Http\Middleware;

use App\Models\Article;
use App\Models\Cnj\CnjProcesso;
use App\Models\SiteModule;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'status' => $request->session()->get('status'),
            'navCounts' => $this->navCounts($request),
        ];
    }

    /**
     * @return array<string, int>
     */
    protected function navCounts(Request $request): array
    {
        $user = $request->user();

        if (! $user || $user->isClient()) {
            return [];
        }

        $counts = [
            'time' => User::query()->teamForSite()->count(),
            'processos' => CnjProcesso::query()->count(),
        ];

        if (! $user->canManageUsers()) {
            return $counts;
        }

        $modules = SiteModule::query()
            ->whereIn('slug', ['areas', 'valores', 'avaliacoes'])
            ->get()
            ->keyBy('slug');

        $areas = $modules->get('areas')?->content['tabs'] ?? [];
        $valores = $modules->get('valores')?->content['items'] ?? [];
        $avaliacoes = $modules->get('avaliacoes')?->content['reviews'] ?? [];

        return [
            ...$counts,
            'leads' => 0,
            'socios' => User::query()->partnersForSite()->count(),
            'areas' => is_array($areas) ? count($areas) : 0,
            'valores' => is_array($valores) ? count($valores) : 0,
            'avaliacoes' => is_array($avaliacoes) ? count($avaliacoes) : 0,
            'content' => Article::query()->count(),
            'users' => User::query()->count(),
        ];
    }
}
