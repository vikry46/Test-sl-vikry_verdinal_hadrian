<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\Departemen;

class PegawaiController extends Controller
{
    // Tampilkan semua data pegawai
    public function index()
    {
        $pegawais = Pegawai::with(['jabatan', 'departemen'])->get();
        return view('pegawai.index', compact('pegawais'));
    }

    // Tampilkan form tambah pegawai
    public function create()
    {
        $jabatans = Jabatan::all();
        $departemens = Departemen::all();
        return view('pegawai.create', compact('jabatans', 'departemens'));
    }

    // Simpan data pegawai baru
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:pegawais,nik',
            'nama' => 'required|unique:pegawais,nama',
            'alamat' => 'required|string',
            'tgl' => 'required|date',
            'no_hp' => 'required|unique:pegawais,no_hp',
            'id_jabatan' => 'required|exists:jabatans,id',
            'id_departemen' => 'required|exists:departemens,id',
        ], [
            'nik.unique' => 'NIK sudah terdaftar',
            'nama.unique' => 'Nama pegawai sudah terdaftar',
            'no_hp.unique' => 'Nomor HP sudah terdaftar',
        ]);

        Pegawai::create($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan');
    }

    // Tampilkan form edit pegawai
    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $jabatans = Jabatan::all();
        $departemens = Departemen::all();

        return view('pegawai.edit', compact('pegawai', 'jabatans', 'departemens'));
    }

    // Update data pegawai
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $request->validate([
            'nik' => 'required|unique:pegawais,nik,' . $pegawai->id,
            'nama' => 'required|unique:pegawais,nama,' . $pegawai->id,
            'alamat' => 'required|string',
            'tgl' => 'required|date',
            'no_hp' => 'required|unique:pegawais,no_hp,' . $pegawai->id,
            'id_jabatan' => 'required|exists:jabatans,id',
            'id_departemen' => 'required|exists:departemens,id',
        ], [
            'nik.unique' => 'NIK sudah terdaftar',
            'nama.unique' => 'Nama pegawai sudah terdaftar',
            'no_hp.unique' => 'Nomor HP sudah terdaftar',
        ]);

        $pegawai->update($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diperbarui');
    }

    // Hapus data pegawai
    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus');
    }
}
