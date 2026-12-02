<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['nama' => 'Naufal Fahmi Putra', 'no_hp' => '080234567890', 'saldo' => 0],
            ['nama' => 'Titanio', 'no_hp' => '089377889900', 'saldo' => 0],
            ['nama' => 'Budi Santoso', 'no_hp' => '080790123344', 'saldo' => 0],
            ['nama' => 'Bagas Pratama', 'no_hp' => '084944556677', 'saldo' => 0],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(['no_hp' => $member['no_hp']], $member);
        }
    }
}
