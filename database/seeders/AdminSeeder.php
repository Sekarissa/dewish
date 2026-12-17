<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dewish.com'],
            [
                'name' => 'DEWISH Admin',
                'password' => Hash::make('DewishAdmin123!'),
                'role' => 'admin',
            ]
        );
    }
}
