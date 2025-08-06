<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeleponSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua pengguna
        $penggunaList = DB::table('pengguna')->get();

        // Untuk setiap pengguna, buat satu telepon
        foreach ($penggunaList as $pengguna) {
            DB::table('telepon')->insert([
                'nomor_telepon' => fake()->phoneNumber(),
                'pengguna_id' => $pengguna->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}