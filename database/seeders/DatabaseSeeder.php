<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun test user
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            KetuaRtSeeder::class,
            WargaSeeder::class,
            PengurusDanUmkmSeeder::class,
            LayananDataSeeder::class,
        ]);
    }
}
