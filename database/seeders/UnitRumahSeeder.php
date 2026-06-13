<?php

namespace Database\Seeders;

use App\Models\UnitRumah;
use Illuminate\Database\Seeder;

class UnitRumahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Blok A (1-50)
        for ($i = 1; $i <= 50; $i++) {
            UnitRumah::firstOrCreate(
                ['blok' => 'A', 'nomor' => (string)$i],
                ['status_ketersediaan' => \App\Enums\StatusKetersediaan::TERSEDIA]
            );
        }

        // Seed Blok B (1-50)
        for ($i = 1; $i <= 50; $i++) {
            UnitRumah::firstOrCreate(
                ['blok' => 'B', 'nomor' => (string)$i],
                ['status_ketersediaan' => \App\Enums\StatusKetersediaan::TERSEDIA]
            );
        }
    }
}
