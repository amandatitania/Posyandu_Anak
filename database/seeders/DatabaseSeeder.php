<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 🔹 Buat user admin default hanya jika belum ada
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'), // password default
            ]
        );

        // 🔹 Panggil seeder lainnya
        $this->call([
            DataImunisasiSeeder::class,
            DataPenimbanganSeeder::class,
        ]);
    }
}
