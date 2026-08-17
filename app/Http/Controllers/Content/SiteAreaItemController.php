<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ReorderSiteAreaItemsRequest;
use App\Http\Requests\Content\SaveSiteAreaItemRequest;
use App\Models\SiteModule;
use App\Support\SiteAreas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SiteAreaItemController extends Controller
{
    public function create(Request $request, string $tab): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->areasModule();
        abort_unless(SiteAreas::tabExists($module, $tab), 404);

        return Inertia::render('conteudo/AreasItem', [
            'item' => null,
            'tab' => $tab,
            'areas' => $module->toAreasForm(),
        ]);
    }

    public function store(SaveSiteAreaItemRequest $request, string $tab): RedirectResponse
    {
        $module = $this->areasModule();
        abort_unless(SiteAreas::tabExists($module, $tab), 404);

        $items = SiteAreas::items($module, $tab);
        $order = (int) ($request->validated('order') ?? count($items) + 1);
        $items = SiteAreas::insertAt(
            $items,
            [
                'title' => $request->validated('title'),
                'desc' => $request->validated('desc'),
                'is_enabled' => $request->boolean('is_enabled'),
            ],
            $order,
        );
        SiteAreas::saveItems($module, $tab, $items);

        $id = max(1, min($order, count($items)));
        $message = 'Card adicionado.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site-area-items.edit', [
            'tab' => $tab,
            'item' => $id,
        ])->with('status', $message);
    }

    public function edit(Request $request, string $tab, int $item): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->areasModule();
        abort_unless(SiteAreas::tabExists($module, $tab), 404);

        $card = SiteAreas::itemForForm($module, $tab, $item);
        abort_if($card === null, 404);

        return Inertia::render('conteudo/AreasItem', [
            'item' => $card,
            'tab' => $tab,
            'areas' => $module->toAreasForm(),
        ]);
    }

    public function update(SaveSiteAreaItemRequest $request, string $tab, int $item): RedirectResponse
    {
        $module = $this->areasModule();
        abort_unless(SiteAreas::tabExists($module, $tab), 404);

        $items = SiteAreas::items($module, $tab);
        $index = $item - 1;
        abort_unless(isset($items[$index]), 404);

        $items[$index]['title'] = $request->validated('title');
        $items[$index]['desc'] = $request->validated('desc');
        $items[$index]['is_enabled'] = $request->boolean('is_enabled');
        $order = (int) ($request->validated('order') ?? $item);
        $items = SiteAreas::moveTo($items, $index, $order);
        SiteAreas::saveItems($module, $tab, $items);

        $id = max(1, min($order, count($items)));
        $message = 'Card atualizado.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site-area-items.edit', [
            'tab' => $tab,
            'item' => $id,
        ])->with('status', $message);
    }

    public function destroy(Request $request, string $tab, int $item): RedirectResponse
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->areasModule();
        abort_unless(SiteAreas::tabExists($module, $tab), 404);

        $items = SiteAreas::items($module, $tab);
        $index = $item - 1;
        abort_unless(isset($items[$index]), 404);

        array_splice($items, $index, 1);
        SiteAreas::saveItems($module, $tab, $items);

        $message = 'Card removido.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', [
            'site_module' => $module,
            'tab' => $tab,
        ])->with('status', $message);
    }

    public function reorder(ReorderSiteAreaItemsRequest $request, string $tab): RedirectResponse
    {
        $module = $this->areasModule();
        abort_unless(SiteAreas::tabExists($module, $tab), 404);

        $items = SiteAreas::items($module, $tab);
        $ordered = [];

        foreach ($request->validated('ids') as $id) {
            $index = ((int) $id) - 1;

            if (! isset($items[$index])) {
                continue;
            }

            $ordered[] = $items[$index];
        }

        if ($ordered !== []) {
            SiteAreas::saveItems($module, $tab, $ordered);
        }

        return back();
    }

    protected function areasModule(): SiteModule
    {
        return SiteModule::query()->where('slug', 'areas')->firstOrFail();
    }
}
