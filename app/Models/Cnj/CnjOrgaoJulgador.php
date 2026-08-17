<?php

namespace App\Models\Cnj;

use Illuminate\Database\Eloquent\Attributes\Fillable;

/**
 * @property string $codigo
 * @property string $nome
 */
#[Fillable([
    'codigo',
    'nome',
])]
class CnjOrgaoJulgador extends CnjModel
{
    protected $table = 'orgaos_julgadores';

    protected $primaryKey = 'codigo';

    public $incrementing = false;

    protected $keyType = 'string';
}
