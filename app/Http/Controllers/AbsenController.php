<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absen;
use App\Models\Pegawai;
use Carbon\Carbon;

class AbsenController extends Controller
{
    // Tampilkan daftar absen
    public function index(Request $request)
    {
        $query = Absen::with('pegawai');

        // Filter berdasarkan nama pegawai
        if ($request->filled('nama')) {
            $query->whereHas('pegawai', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama . '%');
            });
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        $absensis = $query->get();

        // Hitung total jam
        foreach ($absensis as $absen) {
            if ($absen->jam_masuk && $absen->jam_keluar) {
                $jamMasuk = \Carbon\Carbon::createFromFormat('H:i:s', $absen->jam_masuk);
                $jamKeluar = \Carbon\Carbon::createFromFormat('H:i:s', $absen->jam_keluar);
                $absen->setAttribute('total_jam', $jamKeluar->diff($jamMasuk)->format('%H:%I:%S'));
            } else {
                $absen->setAttribute('total_jam', '-');
            }
        }

        $pegawais = Pegawai::all();
        return view('absen.index', compact('absensis', 'pegawais'));
    }



    // Mulai absen
    public function mulai(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|exists:pegawais,id'
        ]);

        $tanggal = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $jamSekarang = Carbon::now('Asia/Jakarta')->format('H:i:s');

        $absen = Absen::firstOrCreate(
            ['id_karyawan' => $request->id_karyawan, 'tanggal' => $tanggal],
            ['jam_masuk' => $jamSekarang]
        );

        return response()->json([
            'id_absensi' => $absen->id_absensi,
            'jam_masuk' => $absen->jam_masuk,
            'tanggal' => $tanggal,
        ]);
    }

    // Selesai absen
    public function selesai(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|exists:pegawais,id'
        ]);

        $tanggal = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $absen = Absen::where('id_karyawan', $request->id_karyawan)
                       ->where('tanggal', $tanggal)
                       ->first();

        if ($absen) {
            $jamKeluar = Carbon::now('Asia/Jakarta')->format('H:i:s');
            $absen->update(['jam_keluar' => $jamKeluar]);

            // Hitung total jam
            if ($absen->jam_masuk) {
                $jamMasuk = Carbon::createFromFormat('H:i:s', $absen->jam_masuk);
                $totalJam = $jamKeluarCarbon = Carbon::createFromFormat('H:i:s', $jamKeluar)
                                ->diff($jamMasuk)
                                ->format('%H:%I:%S');
            } else {
                $totalJam = '-';
            }

            return response()->json([
                'id_absensi' => $absen->id_absensi,
                'jam_keluar' => $jamKeluar,
                'total_jam' => $totalJam,
            ]);
        }

        return response()->json(['error' => 'Belum absen masuk'], 400);
    }

    // Hapus absen
    public function destroy($id)
    {
        $absen = Absen::findOrFail($id);
        $absen->delete();

        return redirect()->back()->with('success', 'Absen berhasil dihapus');
    }
}
