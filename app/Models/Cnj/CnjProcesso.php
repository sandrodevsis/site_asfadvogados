<?php

namespace App\Models\Cnj;

use App\Support\CnjSchema;
use Database\Factories\Cnj\CnjProcessoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $numero_processo
 * @property string|null $tribunal
 * @property string|null $grau
 * @property Carbon|null $data_ajuizamento
 * @property int|null $classe_codigo
 * @property string|null $classe_nome
 * @property array<int, array<string, mixed>>|null $assuntos
 * @property array<string, mixed>|null $orgao_julgador
 * @property array<int, array<string, mixed>>|null $movimentos
 * @property Carbon $atualizado_em
 * @property string|null $orgao_julgador_codigo
 * @property Carbon|null $normalizado_em
 * @property string|null $datajud_id
 * @property int|null $nivel_sigilo
 * @property int|null $sistema_codigo
 * @property string|null $sistema_nome
 * @property int|null $formato_codigo
 * @property string|null $formato_nome
 * @property Carbon|null $data_hora_ultima_atualizacao
 */
#[Fillable([
    'numero_processo',
    'tribunal',
    'grau',
    'data_ajuizamento',
    'classe_codigo',
    'classe_nome',
    'assuntos',
    'orgao_julgador',
    'movimentos',
    'atualizado_em',
    'orgao_julgador_codigo',
    'normalizado_em',
    'datajud_id',
    'nivel_sigilo',
    'sistema_codigo',
    'sistema_nome',
    'formato_codigo',
    'formato_nome',
    'data_hora_ultima_atualizacao',
])]
class CnjProcesso extends CnjModel
{
    /** @use HasFactory<CnjProcessoFactory> */
    use HasFactory;

    protected $table = 'processos';

    protected $primaryKey = 'numero_processo';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_ajuizamento' => 'datetime',
            'atualizado_em' => 'datetime',
            'normalizado_em' => 'datetime',
            'data_hora_ultima_atualizacao' => 'datetime',
            'assuntos' => 'array',
            'orgao_julgador' => 'array',
            'movimentos' => 'array',
            'classe_codigo' => 'integer',
            'nivel_sigilo' => 'integer',
            'sistema_codigo' => 'integer',
            'formato_codigo' => 'integer',
        ];
    }

    protected static function newFactory(): CnjProcessoFactory
    {
        return CnjProcessoFactory::new();
    }

    /**
     * @return HasMany<CnjAssunto, $this>
     */
    public function assuntosRelacionados(): HasMany
    {
        return $this->hasMany(CnjAssunto::class, 'numero_processo', 'numero_processo');
    }

    /**
     * @return HasMany<CnjMovimento, $this>
     */
    public function andamentos(): HasMany
    {
        return $this->hasMany(CnjMovimento::class, 'numero_processo', 'numero_processo')
            ->orderByDesc('data_hora')
            ->orderByDesc('id');
    }

    public function getRouteKeyName(): string
    {
        return 'numero_processo';
    }

    public function resolveRouteBinding($value, $field = null): ?static
    {
        $field ??= $this->getRouteKeyName();
        $digits = CnjSchema::digits((string) $value);

        $processo = static::query()
            ->where($field, $value)
            ->when($digits !== '' && $digits !== $value, fn ($query) => $query->orWhere($field, $digits))
            ->first();

        return $processo instanceof static ? $processo : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function ultimoMovimento(): ?array
    {
        $andamento = $this->andamentos->first();

        if ($andamento) {
            return [
                'nome' => $andamento->movimento_nome,
                'codigo' => $andamento->movimento_codigo,
                'data_hora' => $this->dateIso($andamento->data_hora),
            ];
        }

        $movimentos = $this->movimentos ?? [];

        if ($movimentos === []) {
            return null;
        }

        usort($movimentos, function (array $left, array $right): int {
            return strcmp((string) ($right['data_hora'] ?? ''), (string) ($left['data_hora'] ?? ''));
        });

        $ultimo = $movimentos[0];

        return [
            'nome' => $ultimo['nome'] ?? null,
            'codigo' => $ultimo['codigo'] ?? null,
            'data_hora' => $ultimo['data_hora'] ?? null,
        ];
    }

    public function orgaoNome(): ?string
    {
        $orgao = $this->orgao_julgador;

        if (is_array($orgao) && isset($orgao['nome']) && is_string($orgao['nome'])) {
            return $orgao['nome'];
        }

        return null;
    }

    /**
     * @return array{
     *     numero_processo: string,
     *     numero_formatado: string,
     *     tribunal: string|null,
     *     grau: string|null,
     *     classe_nome: string|null,
     *     orgao_julgador: string|null,
     *     sistema_nome: string|null,
     *     formato_nome: string|null,
     *     nivel_sigilo: int|null,
     *     nivel_sigilo_label: string,
     *     data_ajuizamento: string|null,
     *     data_ajuizamento_label: string|null,
     *     atualizado_em: string|null,
     *     atualizado_em_label: string|null,
     *     ultimo_movimento: array{nome: string|null, codigo: int|string|null, data_hora: string|null, data_hora_label: string|null}|null
     * }
     */
    public function toListPayload(): array
    {
        $ultimo = $this->ultimoMovimento();

        return [
            'numero_processo' => $this->numero_processo,
            'numero_formatado' => CnjSchema::formatNumero($this->numero_processo),
            'tribunal' => $this->tribunal ? strtoupper($this->tribunal) : null,
            'grau' => $this->grau,
            'classe_nome' => $this->classe_nome,
            'orgao_julgador' => $this->orgaoNome(),
            'sistema_nome' => $this->sistema_nome,
            'formato_nome' => $this->formato_nome,
            'nivel_sigilo' => $this->nivel_sigilo,
            'nivel_sigilo_label' => $this->nivelSigiloLabel(),
            'data_ajuizamento' => $this->dateIso($this->data_ajuizamento),
            'data_ajuizamento_label' => $this->dateLabel($this->data_ajuizamento, "d 'de' MMM 'de' yyyy"),
            'atualizado_em' => $this->dateIso($this->atualizado_em),
            'atualizado_em_label' => $this->dateLabel($this->atualizado_em, relative: true),
            'ultimo_movimento' => $ultimo === null ? null : [
                'nome' => isset($ultimo['nome']) && is_string($ultimo['nome']) ? $ultimo['nome'] : null,
                'codigo' => $ultimo['codigo'] ?? null,
                'data_hora' => isset($ultimo['data_hora']) && is_string($ultimo['data_hora']) ? $ultimo['data_hora'] : null,
                'data_hora_label' => $this->dateLabel($ultimo['data_hora'] ?? null),
            ],
        ];
    }

    /**
     * @return array{
     *     numero_processo: string,
     *     numero_formatado: string,
     *     tribunal: string|null,
     *     grau: string|null,
     *     classe_codigo: int|null,
     *     classe_nome: string|null,
     *     orgao_julgador: string|null,
     *     sistema_nome: string|null,
     *     formato_nome: string|null,
     *     nivel_sigilo: int|null,
     *     nivel_sigilo_label: string,
     *     datajud_id: string|null,
     *     data_ajuizamento: string|null,
     *     data_ajuizamento_label: string|null,
     *     atualizado_em: string|null,
     *     atualizado_em_label: string|null,
     *     datajud_atualizado_em_label: string|null,
     *     normalizado_em_label: string|null,
     *     assuntos: array<int, array{codigo: int|null, nome: string|null}>,
     *     movimentos: array<int, array{
     *         codigo: int|null,
     *         nome: string|null,
     *         data_hora: string|null,
     *         data_hora_label: string|null,
     *         orgao_julgador: string|null,
     *         complementos: array<int, array{codigo: int|null, descricao: string|null, descricao_label: string, valor: string|null, nome: string|null}>
     *     }>
     * }
     */
    public function toDetailPayload(): array
    {
        return [
            ...$this->toListPayload(),
            'classe_codigo' => $this->classe_codigo,
            'datajud_id' => $this->datajud_id,
            'datajud_atualizado_em_label' => $this->dateLabel($this->data_hora_ultima_atualizacao),
            'normalizado_em_label' => $this->dateLabel($this->normalizado_em),
            'assuntos' => $this->assuntosPayload(),
            'movimentos' => $this->movimentosPayload(),
        ];
    }

    public function nivelSigiloLabel(): string
    {
        return match ($this->nivel_sigilo) {
            0, null => 'Público',
            1 => 'Segredo de justiça',
            default => 'Sigilo nível '.$this->nivel_sigilo,
        };
    }

    /**
     * @return array<int, array{codigo: int|null, nome: string|null}>
     */
    protected function assuntosPayload(): array
    {
        if ($this->assuntosRelacionados->isNotEmpty()) {
            return $this->assuntosRelacionados
                ->map(fn (CnjAssunto $assunto): array => [
                    'codigo' => $assunto->assunto_codigo,
                    'nome' => $assunto->assunto_nome,
                ])
                ->values()
                ->all();
        }

        $items = [];

        foreach ($this->assuntos ?? [] as $assunto) {
            $codigo = $assunto['codigo'] ?? null;
            $nome = $assunto['nome'] ?? null;

            $items[] = [
                'codigo' => is_numeric($codigo) ? (int) $codigo : null,
                'nome' => is_string($nome) ? $nome : null,
            ];
        }

        return $items;
    }

    /**
     * @return array<int, array{
     *     codigo: int|null,
     *     nome: string|null,
     *     data_hora: string|null,
     *     data_hora_label: string|null,
     *     orgao_julgador: string|null,
     *     complementos: array<int, array{codigo: int|null, descricao: string|null, descricao_label: string, valor: string|null, nome: string|null}>
     * }>
     */
    protected function movimentosPayload(): array
    {
        if ($this->andamentos->isNotEmpty()) {
            return $this->andamentos
                ->map(fn (CnjMovimento $movimento): array => [
                    'codigo' => $movimento->movimento_codigo,
                    'nome' => $movimento->movimento_nome,
                    'data_hora' => $this->dateIso($movimento->data_hora),
                    'data_hora_label' => $this->dateLabel($movimento->data_hora),
                    'orgao_julgador' => $movimento->orgaoNome(),
                    'complementos' => $movimento->complementos
                        ->map(fn (CnjMovimentoComplemento $complemento): array => $complemento->toPayload())
                        ->values()
                        ->all(),
                ])
                ->values()
                ->all();
        }

        return collect($this->movimentos ?? [])
            ->sortByDesc(fn (array $movimento): string => (string) ($movimento['data_hora'] ?? ''))
            ->map(function (array $movimento): array {
                $dataHora = isset($movimento['data_hora']) && is_string($movimento['data_hora'])
                    ? $movimento['data_hora']
                    : null;
                $codigo = $movimento['codigo'] ?? null;
                $nome = $movimento['nome'] ?? null;
                $orgao = $movimento['orgao_julgador'] ?? null;
                $orgaoNome = is_array($orgao) && isset($orgao['nome']) && is_string($orgao['nome'])
                    ? $orgao['nome']
                    : null;
                $complementos = [];

                foreach ($movimento['complementos'] ?? [] as $complemento) {
                    if (! is_array($complemento)) {
                        continue;
                    }

                    $complementos[] = CnjMovimentoComplemento::mapPayload(
                        $complemento['codigo'] ?? null,
                        $complemento['descricao'] ?? null,
                        $complemento['valor'] ?? null,
                        $complemento['nome'] ?? null,
                    );
                }

                return [
                    'codigo' => is_numeric($codigo) ? (int) $codigo : null,
                    'nome' => is_string($nome) ? $nome : null,
                    'data_hora' => $dataHora,
                    'data_hora_label' => $this->dateLabel($dataHora),
                    'orgao_julgador' => $orgaoNome,
                    'complementos' => $complementos,
                ];
            })
            ->values()
            ->all();
    }
}
