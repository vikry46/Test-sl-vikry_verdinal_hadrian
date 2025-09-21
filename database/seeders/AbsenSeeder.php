<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Absen;
use App\Models\Pegawai;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AbsenSeeder extends Seeder
{
    public function run(): void
    {
        $pegawai = Pegawai::first();

        if (!$pegawai) {
            $this->command->warn("Belum ada data pegawai, buat dulu pakai PegawaiSeeder.");
            return;
        }

        $periode = Carbon::create(2025, 9, 1);

        // Simulasi 22 hari kerja
        for ($i = 0; $i < 30; $i++) {
            $tanggal = $periode->copy()->addDays($i);

            // Skip Sabtu & Minggu
            if ($tanggal->isWeekend()) {
                continue;
            }

            Absen::create([
                'id_absensi' => Str::uuid(),
                'id_karyawan' => $pegawai->id,
                'tanggal' => $tanggal->format('Y-m-d'),
                'jam_masuk' => '08:00:00',
                'jam_keluar' => '16:00:00',
            ]);
        }

        $this->command->info("Seeder absensi selesai untuk pegawai {$pegawai->nama}");
    }
}
