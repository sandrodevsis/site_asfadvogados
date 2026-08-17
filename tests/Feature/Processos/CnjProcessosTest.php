<?php

namespace Tests\Feature\Processos;

use App\Models\Cnj\CnjProcesso;
use App\Models\Cnj\CnjProcessoFila;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CnjProcessosTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_processos(): void
    {
        $this->get(route('processos.index'))->assertRedirect(route('login'));
    }

    public function test_clients_cannot_view_processos(): void
    {
        $user = User::factory()->profile(UserProfile::CLIENTE)->create();

        $this->actingAs($user)
            ->get(route('processos.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_list_extracted_processos(): void
    {
        $admin = User::factory()->create();
        $processo = CnjProcesso::factory()->create([
            'numero_processo' => '07145658520268070020',
            'classe_nome' => 'Petição Criminal',
            'tribunal' => 'TJDFT',
        ]);

        $this->actingAs($admin)
            ->get(route('processos.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('processos/Index')
                ->where('stats.extraidos', 1)
                ->where('processos.data.0.numero_processo', $processo->numero_processo)
                ->where('processos.data.0.numero_formatado', '0714565-85.2026.8.07.0020')
                ->where('processos.data.0.classe_nome', 'Petição Criminal')
                ->where('processos.data.0.sistema_nome', 'PJe')
                ->where('processos.data.0.nivel_sigilo_label', 'Público'));
    }

    public function test_administrator_can_view_processo_details(): void
    {
        $admin = User::factory()->create();
        $processo = CnjProcesso::factory()->create([
            'numero_processo' => '07167157820268070007',
            'classe_nome' => 'Procedimento do Juizado Especial Cível',
            'sistema_nome' => 'PJe',
            'formato_nome' => 'Eletrônico',
            'nivel_sigilo' => 0,
            'datajud_id' => 'TJDFT_JE_07167157820268070007',
        ]);

        $movimento = $processo->andamentos()->create([
            'movimento_codigo' => 36,
            'movimento_nome' => 'Redistribuição',
            'data_hora' => now()->subDays(2),
            'orgao_julgador_codigo' => '7064',
        ]);

        $movimento->complementos()->create([
            'complemento_codigo' => 2,
            'complemento_descricao' => 'tipo_de_distribuicao_redistribuicao',
            'complemento_valor' => '2',
            'complemento_nome' => 'sorteio',
        ]);

        $this->actingAs($admin)
            ->get(route('processos.show', $processo))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('processos/Show')
                ->where('processo.numero_processo', '07167157820268070007')
                ->where('processo.classe_nome', 'Procedimento do Juizado Especial Cível')
                ->where('processo.sistema_nome', 'PJe')
                ->where('processo.formato_nome', 'Eletrônico')
                ->where('processo.nivel_sigilo_label', 'Público')
                ->where('processo.datajud_id', 'TJDFT_JE_07167157820268070007')
                ->where('processo.movimentos.0.nome', 'Redistribuição')
                ->where('processo.movimentos.0.complementos.0.nome', 'sorteio')
                ->where('processo.movimentos.0.complementos.0.descricao_label', 'Tipo de distribuicao redistribuicao'));
    }

    public function test_lawyer_can_queue_a_processo_for_cnj_extraction(): void
    {
        $lawyer = User::factory()->profile(UserProfile::ADVOGADO)->create();

        $this->actingAs($lawyer)
            ->post(route('processos.store'), [
                'numero_processo' => '0714565-85.2026.8.07.0020',
                'tribunal' => 'TJDFT',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('processos.index'));

        $this->assertDatabaseHas('processos_para_buscar', [
            'numero_processo' => '07145658520268070020',
            'tribunal' => 'tjdft',
            'status' => CnjProcessoFila::STATUS_PENDENTE,
        ]);
    }
}
