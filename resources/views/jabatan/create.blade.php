{{-- Tambah Jabatan --}}
@extends('layouts.layout') 

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Jabatan</h4>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <a href="/jabatan" class="btn btn-secondary mb-3">← Kembali</a>
            </div>

            {{-- Alert error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/jabatan/store" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Jabatan</label>
                    <input type="text" name="nama_jabatan" class="form-control" value="{{ old('nama_jabatan') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gaji</label>
                    <input type="number" name="gaji" class="form-control" value="{{ old('gaji') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/jabatan" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
