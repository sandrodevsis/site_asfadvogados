<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\SiteMetrics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user?->canManageUsers()) {
            return match ($request->query('section')) {
                'site' => redirect()->route('content.site.index'),
                'articles' => redirect()->route('content.articles.index'),
                'users' => redirect()->route('users.index'),
                default => $this->adminDashboard(),
            };
        }

        if ($user?->isClient()) {
            return Inertia::render('dashboard/Cliente');
        }

        return Inertia::render('dashboard/Equipe');
    }

    private function adminDashboard(): Response
    {
        $users = User::query()
            ->with('profile')
            ->orderBy('name')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role_label' => $user->role_label,
                'inactivated_at' => $user->inactivated_at?->toIso8601String(),
                'initials' => $this->initials($user->name),
            ]);

        $activeUsers = $users->filter(fn (array $user) => $user['inactivated_at'] === null)->count();

        return Inertia::render('Dashboard', [
            'users' => $users,
            'stats' => SiteMetrics::dashboardCards($activeUsers),
        ]);
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];

        return collect($parts)
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }
}
