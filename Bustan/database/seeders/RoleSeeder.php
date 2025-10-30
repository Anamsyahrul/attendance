<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'ADMIN', 'SEKRETARIS', 'BENDAHARA', 'KEAMANAN', 'PENGASUH'
        ];
        foreach ($roles as $role) {
            \App\Models\Role::firstOrCreate(['nama_role' => $role]);
        }
    }
}
