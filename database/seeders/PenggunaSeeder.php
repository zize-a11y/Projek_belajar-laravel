<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            DB::table('pengguna')->insert([
                'nama' => fake()->name(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}