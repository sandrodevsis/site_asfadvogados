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

        if (CnjSchema::hasTable('movimentos')) {
            return;
        }

        Schema::create(CnjSchema::table('movimentos'), function (Blueprint $table) {
            $table->id();
            $table->string('numero_processo', 25);
            $table->integer('movimento_codigo')->nullable();
            $table->text('movimento_nome')->nullable();
            $table->timestampTz('data_hora')->nullable();
            $table->string('orgao_julgador_codigo', 20)->nullable();

            $table->unique(['numero_processo', 'movimento_codigo', 'data_hora'], 'movimentos_processo_codigo_data_unique');
            $table->index('numero_processo');
            $table->index('data_hora');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CnjSchema::table('movimentos'));
    }
};
