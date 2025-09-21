@extends('layouts.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Data Jabatan</h1>
        <a href="/jabatan/create" class="btn btn-primary">Tambah Jabatan</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nama Jabatan</th>
                <th>Gaji</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($zee as $jabatan)
            <tr>
                <td>{{ $jabatan->nama_jabatan }}</td>
                <td>Rp {{ number_format($jabatan->gaji, 0, ',', '.') }}</td>
                <td>
                    <a href="/jabatan/edit/{{ $jabatan->id }}" class="btn btn-sm btn-warning">Edit</a>
                    
                    <form action="{{ url('/jabatan/' . $jabatan->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini? Jika ya, data akan hilang. Jika tidak, data tetap aman.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
