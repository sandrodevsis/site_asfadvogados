<?php

namespace Database\Seeders;

use App\Models\UserProfile;
use Illuminate\Database\Seeder;

class UserProfileSeeder extends Seeder
{
    /**
     * Seed the user profiles catalog.
     */
    public function run(): void
    {
        $profiles = [
            [
                'slug' => UserProfile::ADMINISTRADOR,
                'name' => 'Administrador',
                'can_manage_users' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => UserProfile::DESENVOLVEDOR,
                'name' => 'Desenvolvedor',
                'can_manage_users' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => UserProfile::VENDEDOR,
                'name' => 'Vendedor',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => UserProfile::ADVOGADO,
                'name' => 'Advogado',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => UserProfile::MARKETING,
                'name' => 'Marketing',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => UserProfile::GESTOR,
                'name' => 'Gestor',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => UserProfile::CLIENTE,
                'name' => 'Cliente',
                'can_manage_users' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($profiles as $profile) {
            UserProfile::query()->updateOrCreate(
                ['slug' => $profile['slug']],
                $profile,
            );
        }
    }
}
