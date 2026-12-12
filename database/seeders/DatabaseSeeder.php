<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            EcosystemSeeder::class,
            SimulationSeeder::class,
            ContentSeeder::class,
        ]);
    }
}
