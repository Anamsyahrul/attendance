<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kamar::create([
            'nama_kamar' => 'A1', 'gedung' => 'Gedung A', 'lantai' => 1, 'kapasitas' => 10
        ]);
        \App\Models\Kamar::create([
            'nama_kamar' => 'B1', 'gedung' => 'Gedung B', 'lantai' => 1, 'kapasitas' => 8
        ]);
    }
}
