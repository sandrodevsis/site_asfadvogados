<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ReorderSiteReviewsRequest;
use App\Http\Requests\Content\SaveSiteReviewRequest;
use App\Models\SiteModule;
use App\Support\SiteReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SiteReviewController extends Controller
{
    public function create(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->avaliacoesModule();

        return Inertia::render('conteudo/AvaliacoesItem', [
            'item' => null,
            'avaliacoes' => $module->toAvaliacoesForm(),
        ]);
    }

    public function store(SaveSiteReviewRequest $request): RedirectResponse
    {
        $module = $this->avaliacoesModule();
        $items = SiteReviews::items($module);
        $order = (int) ($request->validated('order') ?? count($items) + 1);
        $items = SiteReviews::insertAt(
            $items,
            [
                'name' => $request->validated('name'),
                'text' => $request->validated('text'),
                'stars' => (int) $request->validated('stars'),
                'is_enabled' => $request->boolean('is_enabled'),
            ],
            $order,
        );
        SiteReviews::save($module, $items);

        $id = max(1, min($order, count($items)));
        $message = 'Avaliação adicionada.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site-reviews.edit', $id)->with('status', $message);
    }

    public function edit(Request $request, int $avaliacao): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->avaliacoesModule();
        $item = SiteReviews::itemForForm($module, $avaliacao);
        abort_if($item === null, 404);

        return Inertia::render('conteudo/AvaliacoesItem', [
            'item' => $item,
            'avaliacoes' => $module->toAvaliacoesForm(),
        ]);
    }

    public function update(SaveSiteReviewRequest $request, int $avaliacao): RedirectResponse
    {
        $module = $this->avaliacoesModule();
        $items = SiteReviews::items($module);
        $index = $avaliacao - 1;
        abort_unless(isset($items[$index]), 404);

        $items[$index]['name'] = $request->validated('name');
        $items[$index]['text'] = $request->validated('text');
        $items[$index]['stars'] = (int) $request->validated('stars');
        $items[$index]['is_enabled'] = $request->boolean('is_enabled');
        $order = (int) ($request->validated('order') ?? $avaliacao);
        $items = SiteReviews::moveTo($items, $index, $order);
        SiteReviews::save($module, $items);

        $id = max(1, min($order, count($items)));
        $message = 'Avaliação atualizada.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site-reviews.edit', $id)->with('status', $message);
    }

    public function destroy(Request $request, int $avaliacao): RedirectResponse
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->avaliacoesModule();
        $items = SiteReviews::items($module);
        $index = $avaliacao - 1;
        abort_unless(isset($items[$index]), 404);

        array_splice($items, $index, 1);
        SiteReviews::save($module, $items);

        $message = 'Avaliação removida.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $module)->with('status', $message);
    }

    public function reorder(ReorderSiteReviewsRequest $request): RedirectResponse
    {
        $module = $this->avaliacoesModule();
        $items = SiteReviews::items($module);
        $ordered = [];

        foreach ($request->validated('ids') as $id) {
            $index = ((int) $id) - 1;

            if (! isset($items[$index])) {
                continue;
            }

            $ordered[] = $items[$index];
        }

        if ($ordered !== []) {
            SiteReviews::save($module, $ordered);
        }

        return back();
    }

    protected function avaliacoesModule(): SiteModule
    {
        return SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();
    }
}
