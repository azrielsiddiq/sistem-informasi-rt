<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class WargaSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'warga@gmail.com'],
            [
                'name' => 'test warga',
                'password' => Hash::make('warga123'),
                'role' => 'warga',
            ]
        );
    }
}
