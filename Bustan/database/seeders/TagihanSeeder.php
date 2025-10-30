<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagihanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $santris = \App\Models\Santri::all();
        foreach ($santris as $santri) {
            \App\Models\Tagihan::create([
                'santri_id' => $santri->id,
                'periode' => date('Ym'),
                'jenis' => 'SPP',
                'nominal' => 250000,
                'status' => 'BELUM LUNAS',
                'jatuh_tempo' => now()->addDays(10),
            ]);
        }
    }
}
