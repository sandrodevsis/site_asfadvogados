<?php

namespace App\Models\Cnj;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $numero_processo
 * @property int|null $assunto_codigo
 * @property string|null $assunto_nome
 */
#[Fillable([
    'numero_processo',
    'assunto_codigo',
    'assunto_nome',
])]
class CnjAssunto extends CnjModel
{
    protected $table = 'assuntos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assunto_codigo' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<CnjProcesso, $this>
     */
    public function processo(): BelongsTo
    {
        return $this->belongsTo(CnjProcesso::class, 'numero_processo', 'numero_processo');
    }
}
