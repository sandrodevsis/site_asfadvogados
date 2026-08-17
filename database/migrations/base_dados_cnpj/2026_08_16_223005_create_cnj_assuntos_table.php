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

        if (CnjSchema::hasTable('assuntos')) {
            return;
        }

        Schema::create(CnjSchema::table('assuntos'), function (Blueprint $table) {
            $table->id();
            $table->string('numero_processo', 25);
            $table->integer('assunto_codigo')->nullable();
            $table->text('assunto_nome')->nullable();

            $table->unique(['numero_processo', 'assunto_codigo']);
            $table->index('numero_processo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CnjSchema::table('assuntos'));
    }
};
