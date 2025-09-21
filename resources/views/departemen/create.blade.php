{{-- Tambah Departemen --}}
@extends('layouts.layout')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Departemen</h4>
        </div>

        <div class="mb-3">
            <a href="{{ route('departemen.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
        </div>

        <div class="card-body">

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

            <form action="{{ route('departemen.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Departemen</label>
                    <input type="text" name="nama_departemen" class="form-control" 
                           value="{{ old('nama_departemen') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('departemen.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection