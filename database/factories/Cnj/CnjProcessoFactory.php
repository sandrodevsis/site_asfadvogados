<?php

namespace Database\Factories\Cnj;

use App\Models\Cnj\CnjProcesso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CnjProcesso>
 */
class CnjProcessoFactory extends Factory
{
    protected $model = CnjProcesso::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $numero = fake()->unique()->numerify('####################');

        return [
            'numero_processo' => $numero,
            'tribunal' => 'TJDFT',
            'grau' => 'JE',
            'data_ajuizamento' => now()->subMonths(2),
            'classe_codigo' => 1727,
            'classe_nome' => 'Petição Criminal',
            'assuntos' => [
                ['codigo' => 10897, 'nome' => 'Competência dos Juizados Especiais'],
            ],
            'orgao_julgador' => [
                'codigo' => 7064,
                'nome' => 'JUIZADO ESPECIAL CRIMINAL DE TAGUATINGA',
            ],
            'movimentos' => [
                [
                    'codigo' => 36,
                    'nome' => 'Redistribuição',
                    'data_hora' => now()->subDays(10)->toIso8601String(),
                    'complementos' => [
                        [
                            'codigo' => 2,
                            'descricao' => 'tipo_de_distribuicao_redistribuicao',
                            'valor' => 2,
                            'nome' => 'sorteio',
                        ],
                    ],
                    'orgao_julgador' => [
                        'codigo' => '7064',
                        'nome' => 'JUIZADO ESPECIAL CRIMINAL DE TAGUATINGA',
                    ],
                ],
                [
                    'codigo' => 132,
                    'nome' => 'Recebimento',
                    'data_hora' => now()->subDays(9)->toIso8601String(),
                ],
            ],
            'atualizado_em' => now(),
            'orgao_julgador_codigo' => '7064',
            'normalizado_em' => now(),
            'datajud_id' => 'TJDFT_JE_'.$numero,
            'nivel_sigilo' => 0,
            'sistema_codigo' => 1,
            'sistema_nome' => 'PJe',
            'formato_codigo' => 1,
            'formato_nome' => 'Eletrônico',
            'data_hora_ultima_atualizacao' => now()->subDay(),
        ];
    }
}
