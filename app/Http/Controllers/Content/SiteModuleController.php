<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ReorderSiteModulesRequest;
use App\Http\Requests\Content\UpdateAreasRequest;
use App\Http\Requests\Content\UpdateAvaliacoesRequest;
use App\Http\Requests\Content\UpdateEquipeRequest;
use App\Http\Requests\Content\UpdateQuemSomosRequest;
use App\Http\Requests\Content\UpdateSiteModuleRequest;
use App\Http\Requests\Content\UpdateSiteModuleSortOrderRequest;
use App\Http\Requests\Content\UpdateSociosRequest;
use App\Http\Requests\Content\UpdateValoresRequest;
use App\Http\Requests\Content\UploadSiteImageRequest;
use App\Models\SiteModule;
use App\Support\SiteImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SiteModuleController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $modules = SiteModule::query()
            ->ordered()
            ->get()
            ->map(fn (SiteModule $module) => $module->toAdminListPayload())
            ->values();

        return Inertia::render('conteudo/Site', [
            'modules' => $modules,
        ]);
    }

    public function reorder(ReorderSiteModulesRequest $request): RedirectResponse
    {
        $slugs = $request->validated('slugs');

        DB::transaction(function () use ($slugs): void {
            foreach ($slugs as $index => $slug) {
                SiteModule::query()
                    ->where('slug', $slug)
                    ->update(['sort_order' => $index + 1]);
            }
        });

        return back();
    }

    public function updateSortOrder(UpdateSiteModuleSortOrderRequest $request, SiteModule $siteModule): RedirectResponse
    {
        $siteModule->moveToSortOrder((int) $request->validated('sort_order'));

        $message = 'Ordem da seção atualizada.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back()->with('status', $message);
    }

    public function edit(Request $request, SiteModule $siteModule): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        if ($siteModule->slug === 'quem-somos') {
            return Inertia::render('conteudo/QuemSomos', [
                'qs' => $siteModule->toQuemSomosForm(),
            ]);
        }

        if ($siteModule->slug === 'socios') {
            return Inertia::render('conteudo/Socios', [
                'sc' => $siteModule->toSociosForm(),
            ]);
        }

        if ($siteModule->slug === 'equipe') {
            return Inertia::render('conteudo/Equipe', [
                'eq' => $siteModule->toEquipeForm(),
            ]);
        }

        if ($siteModule->slug === 'areas') {
            $form = $siteModule->toAreasForm();
            $tab = (string) $request->query('tab', '');

            if (! array_key_exists($tab, $form['tabs'])) {
                $tab = (string) (array_key_first($form['tabs']) ?? 'concursos');
            }

            return Inertia::render('conteudo/Areas', [
                'ar' => $form,
                'tab' => $tab,
            ]);
        }

        if ($siteModule->slug === 'valores') {
            return Inertia::render('conteudo/Valores', [
                'vl' => $siteModule->toValoresForm(),
            ]);
        }

        if ($siteModule->slug === 'avaliacoes') {
            return Inertia::render('conteudo/Avaliacoes', [
                'av' => $siteModule->toAvaliacoesForm(),
            ]);
        }

        return Inertia::render('conteudo/SiteModulo', [
            'module' => $siteModule->toAdminEditPayload(),
        ]);
    }

    public function update(Request $request, SiteModule $siteModule): RedirectResponse
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        if ($siteModule->slug === 'quem-somos') {
            return $this->updateQuemSomos(app(UpdateQuemSomosRequest::class), $siteModule);
        }

        if ($siteModule->slug === 'socios') {
            return $this->updateSocios(app(UpdateSociosRequest::class), $siteModule);
        }

        if ($siteModule->slug === 'equipe') {
            return $this->updateEquipe(app(UpdateEquipeRequest::class), $siteModule);
        }

        if ($siteModule->slug === 'areas') {
            return $this->updateAreas(app(UpdateAreasRequest::class), $siteModule);
        }

        if ($siteModule->slug === 'valores') {
            return $this->updateValores(app(UpdateValoresRequest::class), $siteModule);
        }

        if ($siteModule->slug === 'avaliacoes') {
            return $this->updateAvaliacoes(app(UpdateAvaliacoesRequest::class), $siteModule);
        }

        return $this->updateModule(app(UpdateSiteModuleRequest::class), $siteModule);
    }

    public function updateSocios(UpdateSociosRequest $request, SiteModule $siteModule): RedirectResponse
    {
        abort_unless($siteModule->slug === 'socios', 404);

        $siteModule->fillSocios($request->validated());
        $siteModule->save();

        $message = 'Alterações salvas. A seção "Sócios fundadores" foi atualizada no site.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $siteModule)->with('status', $message);
    }

    public function updateEquipe(UpdateEquipeRequest $request, SiteModule $siteModule): RedirectResponse
    {
        abort_unless($siteModule->slug === 'equipe', 404);

        $siteModule->fillEquipe($request->validated());
        $siteModule->save();

        $message = 'Alterações salvas. A seção "Nosso time" foi atualizada no site.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $siteModule)->with('status', $message);
    }

    public function updateAreas(UpdateAreasRequest $request, SiteModule $siteModule): RedirectResponse
    {
        abort_unless($siteModule->slug === 'areas', 404);

        $siteModule->fillAreas($request->validated());
        $siteModule->save();

        $message = 'Alterações salvas. A seção "Áreas de atuação" foi atualizada no site.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        $tab = (string) $request->query('tab', '');

        return to_route('content.site.edit', array_filter([
            'site_module' => $siteModule,
            'tab' => $tab !== '' ? $tab : null,
        ]))->with('status', $message);
    }

    public function updateValores(UpdateValoresRequest $request, SiteModule $siteModule): RedirectResponse
    {
        abort_unless($siteModule->slug === 'valores', 404);

        $siteModule->fillValores($request->validated());
        $siteModule->save();

        $message = 'Alterações salvas. A seção "Valores inegociáveis" foi atualizada no site.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $siteModule)->with('status', $message);
    }

    public function updateAvaliacoes(UpdateAvaliacoesRequest $request, SiteModule $siteModule): RedirectResponse
    {
        abort_unless($siteModule->slug === 'avaliacoes', 404);

        $siteModule->fillAvaliacoes($request->validated());
        $siteModule->save();

        $message = 'Alterações salvas. A seção "Avaliações" foi atualizada no site.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $siteModule)->with('status', $message);
    }

    public function updateEquipePhoto(UploadSiteImageRequest $request): RedirectResponse
    {
        $siteModule = SiteModule::query()->where('slug', 'equipe')->firstOrFail();

        $content = $siteModule->content ?? [];
        $content['photo'] = SiteImage::store(
            $request->file('photo'),
            'equipe',
            is_string($content['photo'] ?? null) ? $content['photo'] : null,
        );
        $siteModule->update(['content' => $content]);

        $message = 'Foto da equipe atualizada.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $siteModule)->with('status', $message);
    }

    public function updateQuemSomos(UpdateQuemSomosRequest $request, SiteModule $siteModule): RedirectResponse
    {
        abort_unless($siteModule->slug === 'quem-somos', 404);

        $siteModule->fillQuemSomos($request->validated());
        $siteModule->save();

        $message = 'Alterações salvas. A seção "Quem somos" foi atualizada no site.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $siteModule)->with('status', $message);
    }

    public function updateModule(UpdateSiteModuleRequest $request, SiteModule $siteModule): RedirectResponse
    {
        $validated = $request->validated();
        $content = $validated['content'];

        $siteModule->update([
            'title' => $validated['title'],
            'eyebrow' => $validated['eyebrow'],
            'heading' => $validated['heading'],
            'is_published' => $validated['is_published'],
            'content' => $content,
        ]);

        $message = match ($siteModule->slug) {
            'areas' => 'Alterações salvas. A seção "Áreas de atuação" foi atualizada no site.',
            'valores' => 'Alterações salvas. A seção "Valores inegociáveis" foi atualizada no site.',
            'equipe' => 'Alterações salvas. A seção "Nosso time" foi atualizada no site.',
            'avaliacoes' => 'Alterações salvas. A seção "Avaliações" foi atualizada no site.',
            default => 'Módulo atualizado.',
        };

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $siteModule)->with('status', $message);
    }
}
