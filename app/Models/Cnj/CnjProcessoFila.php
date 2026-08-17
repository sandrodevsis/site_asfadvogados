<?php

namespace App\Models\Cnj;

use App\Support\CnjSchema;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $numero_processo
 * @property string $tribunal
 * @property string $status
 * @property string|null $mensagem_erro
 * @property Carbon $criado_em
 * @property Carbon|null $processado_em
 */
#[Fillable([
    'numero_processo',
    'tribunal',
    'status',
    'mensagem_erro',
    'criado_em',
    'processado_em',
])]
class CnjProcessoFila extends CnjModel
{
    public const STATUS_PENDENTE = 'pendente';

    public const STATUS_SUCESSO = 'sucesso';

    public const STATUS_NAO_ENCONTRADO = 'nao_encontrado';

    public const STATUS_ERRO = 'erro';

    protected $table = 'processos_para_buscar';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'criado_em' => 'datetime',
            'processado_em' => 'datetime',
        ];
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePendentes(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDENTE);
    }

    /**
     * @return array{
     *     id: int,
     *     numero_processo: string,
     *     numero_formatado: string,
     *     tribunal: string,
     *     status: string,
     *     status_label: string,
     *     mensagem_erro: string|null,
     *     criado_em_label: string|null,
     *     processado_em_label: string|null
     * }
     */
    public function toAdminPayload(): array
    {
        return [
            'id' => $this->id,
            'numero_processo' => $this->numero_processo,
            'numero_formatado' => CnjSchema::formatNumero($this->numero_processo),
            'tribunal' => strtoupper($this->tribunal),
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'mensagem_erro' => $this->mensagem_erro,
            'criado_em_label' => $this->dateLabel($this->criado_em, relative: true),
            'processado_em_label' => $this->dateLabel($this->processado_em, relative: true),
        ];
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDENTE => 'Pendente',
            self::STATUS_SUCESSO => 'Extraído',
            self::STATUS_NAO_ENCONTRADO => 'Não encontrado',
            self::STATUS_ERRO => 'Erro',
            default => $this->status,
        };
    }
}
