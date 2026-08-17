<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_metric_dailies', function (Blueprint $table) {
            $table->id();
            $table->date('metric_date');
            $table->string('metric', 40);
            $table->unsignedBigInteger('count')->default(0);
            $table->timestamps();

            $table->unique(['metric_date', 'metric']);
            $table->index(['metric', 'metric_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_metric_dailies');
    }
};
