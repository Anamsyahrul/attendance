<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SantriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wali = \App\Models\Wali::first();
        $kamar1 = \App\Models\Kamar::where('nama_kamar', 'A1')->first();
        $kamar2 = \App\Models\Kamar::where('nama_kamar', 'B1')->first();
        \App\Models\Santri::create([
            'nis' => '1001', 'nisn' => '2001', 'nik' => '3001', 'nama' => 'Santri Satu', 'jk' => 'L', 'ttl' => '2010-01-01', 'alamat' => 'Jl. Mawar', 'kamar_id' => $kamar1->id, 'wali_id' => $wali->id, 'status_aktif' => true, 'status_emis' => 'AKTIF'
        ]);
        \App\Models\Santri::create([
            'nis' => '1002', 'nisn' => '2002', 'nik' => '3002', 'nama' => 'Santri Dua', 'jk' => 'P', 'ttl' => '2011-02-02', 'alamat' => 'Jl. Melati', 'kamar_id' => $kamar2->id, 'wali_id' => $wali->id, 'status_aktif' => true, 'status_emis' => 'AKTIF'
        ]);
        \App\Models\Santri::create([
            'nis' => '1003', 'nisn' => '2003', 'nik' => '3003', 'nama' => 'Santri Tiga', 'jk' => 'L', 'ttl' => '2012-03-03', 'alamat' => 'Jl. Kenanga', 'kamar_id' => $kamar1->id, 'wali_id' => $wali->id, 'status_aktif' => true, 'status_emis' => 'AKTIF'
        ]);
    }
}
