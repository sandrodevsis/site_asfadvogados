<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\SiteMaintenance;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SiteSettingsController extends Controller
{
    public function __invoke(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        return Inertia::render('configuracoes/Index', [
            'maintenance' => SiteMaintenance::toAdminPayload(),
        ]);
    }
}
