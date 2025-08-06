<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 50; $i++) {
            DB::table('karyawans')->insert([
                'nama' => fake()->name(),
                'alamat' => fake()->address(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
