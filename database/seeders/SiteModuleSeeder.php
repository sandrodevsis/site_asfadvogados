<?php

namespace Database\Seeders;

use App\Models\SiteModule;
use App\Support\SiteModuleDefaults;
use Illuminate\Database\Seeder;

class SiteModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (SiteModuleDefaults::all() as $module) {
            SiteModule::query()->firstOrCreate(
                ['slug' => $module['slug']],
                $module,
            );
        }
    }
}
