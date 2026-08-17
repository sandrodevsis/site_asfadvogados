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

        if (CnjSchema::hasTable('classes')) {
            return;
        }

        Schema::create(CnjSchema::table('classes'), function (Blueprint $table) {
            $table->integer('codigo')->primary();
            $table->text('nome');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CnjSchema::table('classes'));
    }
};
