<?php

namespace App\Http\Controllers\Processos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Processos\StoreCnjProcessoFilaRequest;
use App\Models\Cnj\CnjProcesso;
use App\Models\Cnj\CnjProcessoFila;
use App\Support\CnjSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CnjProcessoController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()?->canTrackProcesses(), 403);

        $q = trim((string) $request->query('q', ''));
        $tribunal = strtolower(trim((string) $request->query('tribunal', '')));

        $processos = CnjProcesso::query()
            ->with('andamentos')
            ->when($q !== '', function ($query) use ($q) {
                $digits = CnjSchema::digits($q);

                $query->where(function ($builder) use ($q, $digits): void {
                    $builder
                        ->where('numero_processo', 'like', '%'.$q.'%')
                        ->orWhere('classe_nome', 'like', '%'.$q.'%')
                        ->orWhere('tribunal', 'like', '%'.$q.'%');

                    if ($digits !== '') {
                        $builder->orWhere('numero_processo', 'like', '%'.$digits.'%');
                    }
                });
            })
            ->when($tribunal !== '', fn ($query) => $query->whereRaw('lower(tribunal) = ?', [$tribunal]))
            ->orderByDesc('atualizado_em')
            ->paginate(20)
            ->withQueryString();

        $tribunais = CnjProcesso::query()
            ->whereNotNull('tribunal')
            ->where('tribunal', '!=', '')
            ->distinct()
            ->orderBy('tribunal')
            ->pluck('tribunal')
            ->map(fn (string $item) => strtoupper($item))
            ->unique()
            ->values()
            ->all();

        return Inertia::render('processos/Index', [
            'filters' => [
                'q' => $q,
                'tribunal' => $tribunal !== '' ? strtoupper($tribunal) : '',
            ],
            'stats' => [
                'extraidos' => CnjProcesso::query()->count(),
                'pendentes' => CnjProcessoFila::query()->pendentes()->count(),
                'nao_encontrados' => CnjProcessoFila::query()
                    ->where('status', CnjProcessoFila::STATUS_NAO_ENCONTRADO)
                    ->count(),
            ],
            'tribunais' => $tribunais,
            'processos' => [
                'data' => $processos->getCollection()
                    ->map(fn (CnjProcesso $processo) => $processo->toListPayload())
                    ->values()
                    ->all(),
                'from' => $processos->firstItem(),
                'to' => $processos->lastItem(),
                'total' => $processos->total(),
                'prev_url' => $processos->previousPageUrl(),
                'next_url' => $processos->nextPageUrl(),
            ],
            'fila' => CnjProcessoFila::query()
                ->orderByDesc('id')
                ->limit(20)
                ->get()
                ->map(fn (CnjProcessoFila $item) => $item->toAdminPayload())
                ->values()
                ->all(),
        ]);
    }

    public function store(StoreCnjProcessoFilaRequest $request): RedirectResponse
    {
        $numero = $request->validated('numero_processo');
        $tribunal = strtolower($request->validated('tribunal'));

        CnjProcessoFila::query()->firstOrCreate(
            [
                'numero_processo' => $numero,
                'tribunal' => $tribunal,
            ],
            [
                'status' => CnjProcessoFila::STATUS_PENDENTE,
                'criado_em' => now(),
            ],
        );

        $message = 'Processo adicionado à fila de extração da API do CNJ.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('processos.index')->with('status', $message);
    }

    public function show(Request $request, CnjProcesso $processo): Response
    {
        abort_unless($request->user()?->canTrackProcesses(), 403);

        $processo->load(['andamentos.complementos', 'andamentos.orgaoJulgador', 'assuntosRelacionados']);

        return Inertia::render('processos/Show', [
            'processo' => $processo->toDetailPayload(),
        ]);
    }
}
