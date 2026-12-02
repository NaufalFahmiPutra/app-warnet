<?php

namespace Database\Seeders;

use App\Models\Computer;
use App\Models\ComputerType;
use Illuminate\Database\Seeder;

class ComputerSeeder extends Seeder
{
    public function run(): void
    {
        $types = ComputerType::pluck('id', 'nama');

        $computers = [
            [
                'nama_pc' => 'PC-01',
                'computer_type_id' => $types['VIP Gaming'],
                'spesifikasi' => 'RTX 4070, 32GB DDR5, 240Hz',
                'status' => 'tersedia',
            ],
            [
                'nama_pc' => 'PC-02',
                'computer_type_id' => $types['VIP Gaming'],
                'spesifikasi' => 'RTX 4070, 32GB DDR5, 240Hz',
                'status' => 'tersedia',
            ],
            [
                'nama_pc' => 'PC-03',
                'computer_type_id' => $types['Gaming'],
                'spesifikasi' => 'RTX 3060, 16GB DDR4, 165Hz',
                'status' => 'tersedia',
            ],
            [
                'nama_pc' => 'PC-04',
                'computer_type_id' => $types['Gaming'],
                'spesifikasi' => 'RTX 3060, 16GB DDR4, 165Hz',
                'status' => 'tersedia',
            ],
            [
                'nama_pc' => 'PC-05',
                'computer_type_id' => $types['Reguler'],
                'spesifikasi' => 'GTX 1660, 16GB DDR4, 144Hz',
                'status' => 'tersedia',
            ],
            [
                'nama_pc' => 'PC-06',
                'computer_type_id' => $types['Reguler'],
                'spesifikasi' => 'GTX 1660, 16GB DDR4, 144Hz',
                'status' => 'rusak',
            ],
        ];

        foreach ($computers as $computer) {
            Computer::updateOrCreate(['nama_pc' => $computer['nama_pc']], $computer);
        }
    }
}
