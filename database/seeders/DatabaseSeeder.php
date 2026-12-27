<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CoreSeeder::class,
            MusicSeeder::class,
            DevSeeder::class,
            PoliticsSeeder::class,
        ]);
    }
}
