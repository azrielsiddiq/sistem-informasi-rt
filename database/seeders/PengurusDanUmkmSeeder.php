<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PengurusDanUmkmSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'bendahara@gmail.com',
                'name' => 'Bendahara RT',
                'password' => 'bendahara123',
                'role' => 'bendahara',
            ],
            [
                'email' => 'sekretaris@gmail.com',
                'name' => 'Sekretaris RT',
                'password' => 'sekretaris123',
                'role' => 'sekretaris',
            ],
            [
                'email' => 'keamanan@gmail.com',
                'name' => 'Seksi Keamanan',
                'password' => 'keamanan123',
                'role' => 'seksi_keamanan',
            ],
            [
                'email' => 'humas@gmail.com',
                'name' => 'Seksi Kegiatan & Humas',
                'password' => 'humas123',
                'role' => 'seksi_kegiatan_humas',
            ],
            [
                'email' => 'umkm@gmail.com',
                'name' => 'Siti Aminah',
                'password' => 'umkm123',
                'role' => 'pelaku_umkm',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                ]
            );
        }
    }
}
