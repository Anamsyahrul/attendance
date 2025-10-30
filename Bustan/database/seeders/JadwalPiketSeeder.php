<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalPiketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::where('username', 'admin')->first();
        \App\Models\JadwalPiket::create([
            'tanggal' => now(),
            'shift' => 'Pagi',
            'petugas_id' => $admin->id,
        ]);
    }
}
