{{-- Edit Jabatan --}}
@extends('layouts.layout') 

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
            <h4 class="mb-0">Edit Jabatan</h4>
        </div>
        <div class="mb-3">
            <a href="/jabatan" class="btn btn-secondary mb-3">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="/jabatan/update/{{ $christy->id }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Jabatan</label>
                    <input type="text" name="nama_jabatan" class="form-control" 
                           value="{{ $christy->nama_jabatan }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gaji</label>
                    <input type="number" name="gaji" class="form-control" 
                           value="{{ $christy->gaji }}" required>
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="/jabatan" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
