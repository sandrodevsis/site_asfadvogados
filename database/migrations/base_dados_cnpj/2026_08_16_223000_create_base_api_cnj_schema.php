<?php

use App\Support\CnjSchema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        CnjSchema::ensure();
    }

    public function down(): void
    {
        // O schema é compartilhado com as extrações da API do CNJ.
    }
};
