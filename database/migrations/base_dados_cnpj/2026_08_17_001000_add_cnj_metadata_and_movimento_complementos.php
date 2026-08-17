<?php

use App\Support\CnjSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        CnjSchema::ensure();

        $this->addProcessoColumns();
        $this->addMovimentoColumns();
        $this->createComplementosTable();
    }

    public function down(): void
    {
        Schema::dropIfExists(CnjSchema::table('movimento_complementos'));
    }

    protected function addProcessoColumns(): void
    {
        if (! CnjSchema::hasTable('processos')) {
            return;
        }

        $columns = [
            'datajud_id' => fn (Blueprint $table) => $table->string('datajud_id', 80)->nullable(),
            'nivel_sigilo' => fn (Blueprint $table) => $table->integer('nivel_sigilo')->nullable(),
            'sistema_codigo' => fn (Blueprint $table) => $table->integer('sistema_codigo')->nullable(),
            'sistema_nome' => fn (Blueprint $table) => $table->text('sistema_nome')->nullable(),
            'formato_codigo' => fn (Blueprint $table) => $table->integer('formato_codigo')->nullable(),
            'formato_nome' => fn (Blueprint $table) => $table->text('formato_nome')->nullable(),
            'data_hora_ultima_atualizacao' => fn (Blueprint $table) => $table->timestampTz('data_hora_ultima_atualizacao')->nullable(),
        ];

        foreach ($columns as $name => $definition) {
            if (CnjSchema::hasColumn('processos', $name)) {
                continue;
            }

            Schema::table(CnjSchema::table('processos'), $definition);
        }
    }

    protected function addMovimentoColumns(): void
    {
        if (! CnjSchema::hasTable('movimentos') || CnjSchema::hasColumn('movimentos', 'orgao_julgador_codigo')) {
            return;
        }

        Schema::table(CnjSchema::table('movimentos'), function (Blueprint $table) {
            $table->string('orgao_julgador_codigo', 20)->nullable();
        });
    }

    protected function createComplementosTable(): void
    {
        if (CnjSchema::hasTable('movimento_complementos')) {
            return;
        }

        Schema::create(CnjSchema::table('movimento_complementos'), function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('movimento_id');
            $table->integer('complemento_codigo')->nullable();
            $table->text('complemento_descricao')->nullable();
            $table->text('complemento_valor')->nullable();
            $table->text('complemento_nome')->nullable();

            $table->index('movimento_id', 'idx_movimento_complementos_movimento_id');
        });
    }
};
