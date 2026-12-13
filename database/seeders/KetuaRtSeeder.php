<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KetuaRtSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'ketuart@gmail.com'],
            [
                'name' => 'Ketua RT',
                'password' => Hash::make('ketuart123'),
                'role' => 'ketua_rt',
            ]
        );
    }
}