<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;
use App\Models\Pegawai;
use App\Models\Absen;
use Carbon\Carbon;

class GajiController extends Controller
{
    // Tampilkan daftar gaji
    public function index()
    {
        $gajis = Gaji::with('pegawai')->orderBy('periode', 'desc')->get();
        return view('gaji.index', compact('gajis'));
    }

    // Form tambah gaji
    public function create()
    {
        $pegawais = Pegawai::with('jabatan')->get();
        return view('gaji.create', compact('pegawais'));
    }

    // Simpan gaji baru
    public function store(Request $request)
    {
        $request->validate([
            'id_pegawai' => 'required|exists:pegawais,id',
            'periode' => 'required|date_format:Y-m',
            'tunjangan' => 'nullable|numeric',
            'potongan' => 'nullable|numeric',
        ]);

        $pegawai = Pegawai::with('jabatan')->findOrFail($request->id_pegawai);

        // Gaji bulanan dari tabel jabatan
        $gajiBulanan = $pegawai->jabatan->gaji;

        // Total jam kerja normal dalam sebulan (22 hari × 8 jam = 176 jam)
        $jamKerjaNormal = 22 * 8;

        // Ambil absensi bulan itu
        $absensis = Absen::where('id_karyawan', $pegawai->id)
            ->whereMonth('tanggal', Carbon::parse($request->periode)->month)
            ->whereYear('tanggal', Carbon::parse($request->periode)->year)
            ->get();

        // Hitung total jam kerja real dari absensi
        $totalJamKerja = 0;
        foreach ($absensis as $absen) {
            if ($absen->jam_masuk && $absen->jam_keluar) {
                $totalJamKerja += Carbon::parse($absen->jam_keluar)
                    ->diffInMinutes(Carbon::parse($absen->jam_masuk)) / 60; // menit → jam
            }
        }

        // Hitung gaji per jam
        $gajiPerJam = $gajiBulanan / $jamKerjaNormal;

        // Hitung gaji pokok sesuai jam hadir
        $gajiPokok = $gajiPerJam * $totalJamKerja;

        // Hitung total gaji
        $tunjangan = $request->tunjangan ?? 0;
        $potongan = $request->potongan ?? 0;
        $gajiTotal = $gajiPokok + $tunjangan - $potongan;

        Gaji::create([
            'id_pegawai' => $pegawai->id,
            'periode' => $request->periode,
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'gaji_total' => $gajiTotal,
        ]);

        return redirect()->route('gaji.index')->with('success', 'Gaji berhasil disimpan!');
    }

    // Form edit gaji
    public function edit($id)
    {
        $gaji = Gaji::findOrFail($id);
        $pegawais = Pegawai::with('jabatan')->get();
        return view('gaji.edit', compact('gaji', 'pegawais'));
    }

    // Update gaji
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_pegawai' => 'required|exists:pegawais,id',
            'periode' => 'required|date_format:Y-m',
            'tunjangan' => 'nullable|numeric',
            'potongan' => 'nullable|numeric',
        ]);

        $pegawai = Pegawai::with('jabatan')->findOrFail($request->id_pegawai);

        $gajiBulanan = $pegawai->jabatan->gaji;
        $jamKerjaNormal = 22 * 8;

        $absensis = Absen::where('id_karyawan', $pegawai->id)
            ->whereMonth('tanggal', Carbon::parse($request->periode)->month)
            ->whereYear('tanggal', Carbon::parse($request->periode)->year)
            ->get();

        $totalJamKerja = 0;
        foreach ($absensis as $absen) {
            if ($absen->jam_masuk && $absen->jam_keluar) {
                $totalJamKerja += Carbon::parse($absen->jam_keluar)
                    ->diffInMinutes(Carbon::parse($absen->jam_masuk)) / 60;
            }
        }

        $gajiPerJam = $gajiBulanan / $jamKerjaNormal;
        $gajiPokok = $gajiPerJam * $totalJamKerja;

        $tunjangan = $request->tunjangan ?? 0;
        $potongan = $request->potongan ?? 0;
        $gajiTotal = $gajiPokok + $tunjangan - $potongan;

        $gaji = Gaji::findOrFail($id);
        $gaji->update([
            'id_pegawai' => $pegawai->id,
            'periode' => $request->periode,
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'gaji_total' => $gajiTotal,
        ]);

        return redirect()->route('gaji.index')->with('success', 'Gaji berhasil diupdate!');
    }

    // Hapus gaji
    public function destroy($id)
    {
        $gaji = Gaji::findOrFail($id);
        $gaji->delete();

        return redirect()->route('gaji.index')->with('success', 'Gaji berhasil dihapus!');
    }
}
