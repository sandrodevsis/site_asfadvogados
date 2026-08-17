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

        if (CnjSchema::hasTable('orgaos_julgadores')) {
            return;
        }

        Schema::create(CnjSchema::table('orgaos_julgadores'), function (Blueprint $table) {
            $table->string('codigo', 20)->primary();
            $table->text('nome');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CnjSchema::table('orgaos_julgadores'));
    }
};
