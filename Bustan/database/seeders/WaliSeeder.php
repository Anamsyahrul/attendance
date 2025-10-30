<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WaliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Wali::create([
            'nama' => 'Bapak Ahmad',
            'telp' => '08123456789',
            'alamat' => 'Jl. Pesantren No. 1',
            'hubungan' => 'Ayah'
        ]);
    }
}
