<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\FasilitasSeeder;
use Database\Seeders\GedungFasilitasSeeder;
use Database\Seeders\GedungSeeder;
use Database\Seeders\HariLiburSeeder;
use Database\Seeders\JadwalGedungSeeder;
use Database\Seeders\PeminjamanSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            GedungSeeder::class,
            FasilitasSeeder::class,
            GedungFasilitasSeeder::class,
            PeminjamanSeeder::class,
            JadwalGedungSeeder::class,
            HariLiburSeeder::class,
        ]);
    }
}
