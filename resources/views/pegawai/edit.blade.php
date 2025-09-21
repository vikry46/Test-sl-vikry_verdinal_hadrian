{{-- Edit Pegawai --}}
@extends('layouts.layout') 

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
            <h4 class="mb-0">Edit Pegawai</h4>
        </div>
        <div class="mb-3">
            <a href="{{ route('pegawai.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control" 
                           value="{{ old('nik', $pegawai->nik) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" 
                           value="{{ old('nama', $pegawai->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control" 
                           value="{{ old('alamat', $pegawai->alamat) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl" class="form-control" 
                           value="{{ old('tgl', $pegawai->tgl) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" 
                           value="{{ old('no_hp', $pegawai->no_hp) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <select name="id_jabatan" class="form-select" required>
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach($jabatans as $jabatan)
                            <option value="{{ $jabatan->id }}" 
                                {{ old('id_jabatan', $pegawai->id_jabatan) == $jabatan->id ? 'selected' : '' }}>
                                {{ $jabatan->nama_jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Departemen</label>
                    <select name="id_departemen" class="form-select" required>
                        <option value="">-- Pilih Departemen --</option>
                        @foreach($departemens as $departemen)
                            <option value="{{ $departemen->id }}" 
                                {{ old('id_departemen', $pegawai->id_departemen) == $departemen->id ? 'selected' : '' }}>
                                {{ $departemen->nama_departemen }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
