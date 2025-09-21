<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jabatan;
use Illuminate\Support\Str;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        Jabatan::create([
            'id' => Str::uuid(),
            'nama_jabatan' => 'Staff',
            'gaji' => 3000000, 
        ]);

        Jabatan::create([
            'id' => Str::uuid(),
            'nama_jabatan' => 'Manager',
            'gaji' => 7000000, 
        ]);
    }
}
