<?php

namespace App\Models\Cnj;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $movimento_id
 * @property int|null $complemento_codigo
 * @property string|null $complemento_descricao
 * @property string|null $complemento_valor
 * @property string|null $complemento_nome
 */
#[Fillable([
    'movimento_id',
    'complemento_codigo',
    'complemento_descricao',
    'complemento_valor',
    'complemento_nome',
])]
class CnjMovimentoComplemento extends CnjModel
{
    protected $table = 'movimento_complementos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'movimento_id' => 'integer',
            'complemento_codigo' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<CnjMovimento, $this>
     */
    public function movimento(): BelongsTo
    {
        return $this->belongsTo(CnjMovimento::class, 'movimento_id');
    }

    /**
     * @return array{codigo: int|null, descricao: string|null, descricao_label: string, valor: string|null, nome: string|null}
     */
    public function toPayload(): array
    {
        return self::mapPayload(
            $this->complemento_codigo,
            $this->complemento_descricao,
            $this->complemento_valor,
            $this->complemento_nome,
        );
    }

    /**
     * @return array{codigo: int|null, descricao: string|null, descricao_label: string, valor: string|null, nome: string|null}
     */
    public static function mapPayload(mixed $codigo, mixed $descricao, mixed $valor, mixed $nome): array
    {
        $descricaoText = is_string($descricao) ? $descricao : null;

        return [
            'codigo' => is_numeric($codigo) ? (int) $codigo : null,
            'descricao' => $descricaoText,
            'descricao_label' => self::labelFromDescricao($descricaoText),
            'valor' => is_scalar($valor) ? (string) $valor : null,
            'nome' => is_string($nome) ? $nome : (is_scalar($nome) ? (string) $nome : null),
        ];
    }

    public static function labelFromDescricao(?string $descricao): string
    {
        if ($descricao === null || trim($descricao) === '') {
            return 'Complemento';
        }

        $label = str_replace('_', ' ', $descricao);

        return mb_strtoupper(mb_substr($label, 0, 1)).mb_substr($label, 1);
    }
}
