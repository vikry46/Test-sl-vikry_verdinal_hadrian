<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;

class JabatanController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $zee = Jabatan::all();
        // dd($zee);
        return view('jabatan.index', compact('zee'));
    }

    // Tampilkan form tambah
    public function create()
    {
        return view('jabatan.create');
    }

    // Proses simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|unique:jabatans,nama_jabatan',
            'gaji' => 'required|numeric',
        ],[
            'nama_jabatan.unique' => 'Nama jabatan yang Anda input sudah ada silahkan ganti.'
        ]);

        Jabatan::create($request->only(['nama_jabatan','gaji']));

        return redirect('/jabatan')->with('success', 'Jabatan berhasil ditambahkan');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $christy = Jabatan::findOrFail($id);
        return view('jabatan.edit', compact('christy'));
    }

    // Proses update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'gaji' => 'required|numeric',
        ]);

        $gita = Jabatan::findOrFail($id);
        $gita->update($request->only(['nama_jabatan','gaji']));

        return redirect('/jabatan')->with('success', 'Jabatan berhasil diperbarui');
    }

    // Hapus data
    public function destroy($id)
    {
        $teline = Jabatan::findOrFail($id);
        $teline->delete();

        return redirect('/jabatan')->with('success', 'Jabatan berhasil dihapus');
    }
}
