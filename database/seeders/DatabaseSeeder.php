<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ExhibitSeeder::class);
        $this->call(WorldWideWebExhibitSeeder::class);
        $this->call(ExhibitEnhancementsSeeder::class);
    }
}
