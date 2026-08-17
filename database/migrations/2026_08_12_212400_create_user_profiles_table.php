<?php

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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 32)->unique();
            $table->string('name');
            $table->boolean('can_manage_users')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        DB::table('user_profiles')->insert([
            [
                'slug' => 'administrador',
                'name' => 'Administrador',
                'can_manage_users' => true,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'desenvolvedor',
                'name' => 'Desenvolvedor',
                'can_manage_users' => true,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'vendedor',
                'name' => 'Vendedor',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'advogado',
                'name' => 'Advogado',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'marketing',
                'name' => 'Marketing',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'gestor',
                'name' => 'Gestor',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $adminProfileId = (int) DB::table('user_profiles')
            ->where('slug', 'administrador')
            ->value('id');

        Schema::table('users', function (Blueprint $table) use ($adminProfileId) {
            $table->foreignId('user_profile_id')
                ->after('email')
                ->default($adminProfileId)
                ->constrained('user_profiles')
                ->restrictOnDelete();
        });

        $profiles = DB::table('user_profiles')->pluck('id', 'slug');

        foreach ($profiles as $slug => $profileId) {
            DB::table('users')
                ->where('role', $slug)
                ->update(['user_profile_id' => $profileId]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)
                ->default('administrador')
                ->after('email');
            $table->index('role');
        });

        $profiles = DB::table('user_profiles')->pluck('slug', 'id');

        foreach ($profiles as $profileId => $slug) {
            DB::table('users')
                ->where('user_profile_id', $profileId)
                ->update(['role' => $slug]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_profile_id');
        });

        Schema::dropIfExists('user_profiles');
    }
};
