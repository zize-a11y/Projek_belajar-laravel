<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus user sebelumnya (tidak reset ID, aman untuk foreign key)
        User::query()->delete();

        // Buat satu user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Jalankan seeder lainnya
        $this->call([
            PegawaiSeeder::class,
            MahasiswaSeeder::class,
            KaryawanSeeder::class,
            GuruSeeder::class,
            PenggunaSeeder::class,
            TeleponSeeder::class,
            ArticleSeeder::class,
        ]);


    }
}
