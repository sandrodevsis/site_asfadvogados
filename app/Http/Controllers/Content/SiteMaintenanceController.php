<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Content\EnableSiteMaintenanceRequest;
use App\Models\SiteMaintenance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SiteMaintenanceController extends Controller
{
    public function enable(EnableSiteMaintenanceRequest $request): RedirectResponse
    {
        if (SiteMaintenance::isActive()) {
            return back()->with('status', 'O site já está em manutenção.');
        }

        SiteMaintenance::query()->create([
            'user_id' => $request->user()->id,
            'enabled_at' => now(),
            'justification' => $request->validated('justification'),
            'disabled_at' => null,
        ]);

        $message = 'Modo manutenção ativado. Visitantes verão a página de manutenção.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back()->with('status', $message);
    }

    public function disable(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $current = SiteMaintenance::current();

        if (! $current) {
            return back()->with('status', 'O site já está no ar.');
        }

        $current->update([
            'disabled_at' => now(),
        ]);

        $message = 'Modo manutenção desativado. O site voltou ao ar.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back()->with('status', $message);
    }
}
