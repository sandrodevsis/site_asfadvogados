<?php

namespace App\Http\Controllers;

use App\Support\SiteMetrics;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardMetricsController extends Controller
{
    public function __invoke(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        return Inertia::render('dashboard/Metricas', SiteMetrics::detailPayload());
    }
}
