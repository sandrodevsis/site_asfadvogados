<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::table('user_profiles')->where('slug', 'cliente')->exists()) {
            return;
        }

        $now = now();

        DB::table('user_profiles')->insert([
            'slug' => 'cliente',
            'name' => 'Cliente',
            'can_manage_users' => false,
            'is_active' => true,
            'sort_order' => 7,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('user_profiles')
            ->where('slug', 'cliente')
            ->delete();
    }
};
