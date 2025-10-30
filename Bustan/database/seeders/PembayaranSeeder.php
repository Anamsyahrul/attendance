<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tagihan = \App\Models\Tagihan::first();
        $admin = \App\Models\User::where('username', 'admin')->first();
        \App\Models\Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'tanggal' => now(),
            'jumlah_bayar' => 250000,
            'metode' => 'TUNAI',
            'no_bukti' => 'BAYAR001',
            'kasir_user_id' => $admin->id,
            'catatan' => 'Pembayaran SPP',
        ]);
    }
}
