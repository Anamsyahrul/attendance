<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PelanggaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $santri = \App\Models\Santri::first();
        $jenis = \App\Models\JenisPelanggaran::firstOrCreate([
            'nama_jenis' => 'Terlambat',
            'default_poin' => 10,
            'default_tingkat' => 'Ringan',
        ]);
        $sanksi = \App\Models\Sanksi::firstOrCreate([
            'nama_sanksi' => 'Teguran',
            'deskripsi' => 'Teguran lisan',
        ]);
        $admin = \App\Models\User::where('username', 'admin')->first();
        \App\Models\Pelanggaran::create([
            'santri_id' => $santri->id,
            'jenis_id' => $jenis->id,
            'tingkat' => 'Ringan',
            'tanggal' => now(),
            'keterangan' => 'Terlambat masuk kelas',
            'poin' => 10,
            'sanksi_id' => $sanksi->id,
            'petugas_id' => $admin->id,
        ]);
    }
}
