<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DepartemenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('departemens')->insert([
            [
                'id' => Str::uuid(),
                'uuid' => Str::uuid(),
                'nama_departemen' => 'IT',
                'delete' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'uuid' => Str::uuid(),
                'nama_departemen' => 'HRD',
                'delete' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'uuid' => Str::uuid(),
                'nama_departemen' => 'Keuangan',
                'delete' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
