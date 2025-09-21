<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departemen;

class DepartemenController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $departemens = Departemen::all();
        return view('departemen.index', compact('departemens'));
    }

    // Form tambah
    public function create()
    {
        return view('departemen.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_departemen' => 'required|string|max:255|unique:departemens,nama_departemen',
        ], [
            'nama_departemen.unique' => 'Nama departemen yang Anda input sudah ada.'
        ]);

        Departemen::create([
            'nama_departemen' => $request->nama_departemen,
            'delete' => 0
        ]);

        return redirect()->route('departemen.index')
                         ->with('success', 'Departemen berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $departemen = Departemen::findOrFail($id);
        return view('departemen.edit', compact('departemen'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $departemen = Departemen::findOrFail($id);

        $request->validate([
            'nama_departemen' => 'required|string|max:255|unique:departemens,nama_departemen,' . $departemen->id,
        ], [
            'nama_departemen.unique' => 'Nama departemen yang Anda input sudah ada.'
        ]);

        $departemen->update([
            'nama_departemen' => $request->nama_departemen
        ]);

        return redirect()->route('departemen.index')
                         ->with('success', 'Departemen berhasil diperbarui');
    }

    // Hapus data (soft delete)
    public function destroy($id)
    {
        $departemen = Departemen::findOrFail($id);
        $departemen->delete();

        return redirect()->route('departemen.index')
                         ->with('success', 'Departemen berhasil dihapus');
    }
}