<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\Departemen;
use Illuminate\Support\Str;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $jabatan = Jabatan::where('nama_jabatan', 'Staff')->first();
        $departemen = Departemen::first();

        if (!$jabatan || !$departemen) {
            $this->command->warn("Seeder Pegawai dilewati: jabatan/departemen belum ada.");
            return;
        }

        Pegawai::create([
            'id'            => Str::uuid(),
            'nik'           => 'EMP001',
            'nama'          => 'Budi Santoso',
            'alamat'        => 'Jl. Mawar No. 123',
            'tgl'           => '1995-01-15',
            'no_hp'         => '081234567890',
            'id_jabatan'    => $jabatan->id,
            'id_departemen' => $departemen->id,
        ]);

        $this->command->info("Seeder Pegawai selesai → 1 pegawai ditambahkan (Budi Santoso).");
    }
}
