<?php

use App\Support\SiteModuleDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_modules', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 64)->unique();
            $table->string('title');
            $table->string('eyebrow');
            $table->string('heading');
            $table->string('section_anchor', 64);
            $table->json('content');
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        foreach (SiteModuleDefaults::all() as $module) {
            DB::table('site_modules')->insert([
                'slug' => $module['slug'],
                'title' => $module['title'],
                'eyebrow' => $module['eyebrow'],
                'heading' => $module['heading'],
                'section_anchor' => $module['section_anchor'],
                'content' => json_encode($module['content'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_published' => $module['is_published'],
                'sort_order' => $module['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_modules');
    }
};
