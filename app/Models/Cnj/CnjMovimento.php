<?php

namespace App\Models\Cnj;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $numero_processo
 * @property int|null $movimento_codigo
 * @property string|null $movimento_nome
 * @property Carbon|null $data_hora
 * @property string|null $orgao_julgador_codigo
 */
#[Fillable([
    'numero_processo',
    'movimento_codigo',
    'movimento_nome',
    'data_hora',
    'orgao_julgador_codigo',
])]
class CnjMovimento extends CnjModel
{
    protected $table = 'movimentos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'movimento_codigo' => 'integer',
            'data_hora' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<CnjProcesso, $this>
     */
    public function processo(): BelongsTo
    {
        return $this->belongsTo(CnjProcesso::class, 'numero_processo', 'numero_processo');
    }

    /**
     * @return BelongsTo<CnjOrgaoJulgador, $this>
     */
    public function orgaoJulgador(): BelongsTo
    {
        return $this->belongsTo(CnjOrgaoJulgador::class, 'orgao_julgador_codigo', 'codigo');
    }

    /**
     * @return HasMany<CnjMovimentoComplemento, $this>
     */
    public function complementos(): HasMany
    {
        return $this->hasMany(CnjMovimentoComplemento::class, 'movimento_id');
    }

    public function orgaoNome(): ?string
    {
        $nome = $this->orgaoJulgador?->nome;

        return is_string($nome) && $nome !== '' ? $nome : null;
    }
}
