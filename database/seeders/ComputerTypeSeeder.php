<?php

namespace Database\Seeders;

use App\Models\ComputerType;
use Illuminate\Database\Seeder;

class ComputerTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['nama' => 'Reguler', 'tarif_per_jam' => 5000],
            ['nama' => 'Gaming', 'tarif_per_jam' => 7000],
            ['nama' => 'VIP Gaming', 'tarif_per_jam' => 10000],
        ];

        foreach ($types as $type) {
            ComputerType::updateOrCreate(['nama' => $type['nama']], $type);
        }
    }
}
