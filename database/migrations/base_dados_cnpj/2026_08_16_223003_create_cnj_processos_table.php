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

        if (CnjSchema::hasTable('processos')) {
            return;
        }

        Schema::create(CnjSchema::table('processos'), function (Blueprint $table) {
            $table->string('numero_processo', 25)->primary();
            $table->string('tribunal', 20)->nullable();
            $table->string('grau', 10)->nullable();
            $table->timestampTz('data_ajuizamento')->nullable();
            $table->integer('classe_codigo')->nullable();
            $table->text('classe_nome')->nullable();
            CnjSchema::json($table, 'assuntos');
            CnjSchema::json($table, 'orgao_julgador');
            CnjSchema::json($table, 'movimentos');
            $table->timestampTz('atualizado_em')->useCurrent();
            $table->string('orgao_julgador_codigo', 20)->nullable();
            $table->timestampTz('normalizado_em')->nullable();
            $table->string('datajud_id', 80)->nullable();
            $table->integer('nivel_sigilo')->nullable();
            $table->integer('sistema_codigo')->nullable();
            $table->text('sistema_nome')->nullable();
            $table->integer('formato_codigo')->nullable();
            $table->text('formato_nome')->nullable();
            $table->timestampTz('data_hora_ultima_atualizacao')->nullable();

            $table->index('tribunal');
            $table->index('atualizado_em');
            $table->index('classe_codigo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CnjSchema::table('processos'));
    }
};
