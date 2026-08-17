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

        if (CnjSchema::hasTable('processos_para_buscar')) {
            return;
        }

        Schema::create(CnjSchema::table('processos_para_buscar'), function (Blueprint $table) {
            $table->id();
            $table->string('numero_processo', 25);
            $table->string('tribunal', 20);
            $table->string('status', 20)->default('pendente');
            $table->text('mensagem_erro')->nullable();
            $table->timestampTz('criado_em')->useCurrent();
            $table->timestampTz('processado_em')->nullable();

            $table->unique(['numero_processo', 'tribunal']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CnjSchema::table('processos_para_buscar'));
    }
};
