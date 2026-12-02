<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'AdminWarnet',
                'email' => 'admin@gmail.com',
                'password' => 'admin1234',
                'role' => 'admin',
            ],
            [
                'name' => 'Operator1',
                'email' => 'operator@gmail.com',
                'password' => 'operator1234',
                'role' => 'operator',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
