<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Support\SitePeople;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the initial administrator, developer, client and team users.
     */
    public function run(): void
    {
        $developerProfileId = UserProfile::idBySlug(UserProfile::DESENVOLVEDOR);
        $clientProfileId = UserProfile::idBySlug(UserProfile::CLIENTE);

        User::query()->updateOrCreate(
            ['email' => 'dev@asfadvogados.com.br'],
            [
                'name' => 'Sandro Resende',
                'phone' => '5561999990000',
                'user_profile_id' => $developerProfileId,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'cliente@asfadvogados.com.br'],
            [
                'name' => 'Ana Paula Ribeiro',
                'phone' => '5561988880000',
                'user_profile_id' => $clientProfileId,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        SitePeople::ensureDefaults();
    }
}
