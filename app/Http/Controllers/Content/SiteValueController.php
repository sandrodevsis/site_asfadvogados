<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ReorderSiteValuesRequest;
use App\Http\Requests\Content\SaveSiteValueRequest;
use App\Models\SiteModule;
use App\Support\SiteValues;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SiteValueController extends Controller
{
    public function create(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->valoresModule();

        return Inertia::render('conteudo/ValoresItem', [
            'item' => null,
            'valores' => $module->toValoresForm(),
        ]);
    }

    public function store(SaveSiteValueRequest $request): RedirectResponse
    {
        $module = $this->valoresModule();
        $items = SiteValues::items($module);
        $order = (int) ($request->validated('order') ?? count($items) + 1);
        $items = SiteValues::insertAt(
            $items,
            $request->safe()->only(['title', 'text']),
            $order,
        );
        SiteValues::save($module, $items);

        $id = max(1, min($order, count($items)));
        $message = 'Valor adicionado.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site-values.edit', $id)->with('status', $message);
    }

    public function edit(Request $request, int $valor): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->valoresModule();
        $item = SiteValues::itemForForm($module, $valor);
        abort_if($item === null, 404);

        return Inertia::render('conteudo/ValoresItem', [
            'item' => $item,
            'valores' => $module->toValoresForm(),
        ]);
    }

    public function update(SaveSiteValueRequest $request, int $valor): RedirectResponse
    {
        $module = $this->valoresModule();
        $items = SiteValues::items($module);
        $index = $valor - 1;
        abort_unless(isset($items[$index]), 404);

        $items[$index]['title'] = $request->validated('title');
        $items[$index]['text'] = $request->validated('text');
        $order = (int) ($request->validated('order') ?? $valor);
        $items = SiteValues::moveTo($items, $index, $order);
        SiteValues::save($module, $items);

        $id = max(1, min($order, count($items)));
        $message = 'Valor atualizado.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site-values.edit', $id)->with('status', $message);
    }

    public function destroy(Request $request, int $valor): RedirectResponse
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $module = $this->valoresModule();
        $items = SiteValues::items($module);
        $index = $valor - 1;
        abort_unless(isset($items[$index]), 404);

        array_splice($items, $index, 1);
        SiteValues::save($module, $items);

        $message = 'Valor removido.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $module)->with('status', $message);
    }

    public function reorder(ReorderSiteValuesRequest $request): RedirectResponse
    {
        $module = $this->valoresModule();
        $items = SiteValues::items($module);
        $ordered = [];

        foreach ($request->validated('ids') as $id) {
            $index = ((int) $id) - 1;

            if (! isset($items[$index])) {
                continue;
            }

            $ordered[] = $items[$index];
        }

        if ($ordered !== []) {
            SiteValues::save($module, $ordered);
        }

        return back();
    }

    protected function valoresModule(): SiteModule
    {
        return SiteModule::query()->where('slug', 'valores')->firstOrFail();
    }
}
