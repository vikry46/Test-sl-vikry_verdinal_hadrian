@extends('layouts.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Data Pegawai</h1>
        <a href="/pegawai/create" class="btn btn-primary">Tambah Pegawai</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>No HP</th>
                <th>Jabatan</th>
                <th>Departemen</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawais as $pegawai)
            <tr>
                <td>{{ $pegawai->nik }}</td>
                <td>{{ $pegawai->nama }}</td>
                <td>{{ $pegawai->alamat }}</td>
                <td>{{ $pegawai->tgl }}</td>
                <td>{{ $pegawai->no_hp }}</td>
                <td>{{ $pegawai->jabatan?->nama_jabatan ?? '-' }}</td>
                <td>{{ $pegawai->departemen?->nama_departemen ?? '-' }}</td>
                <td>
                    <a href="/pegawai/edit/{{ $pegawai->id }}" class="btn btn-sm btn-warning">Edit</a>
                    
                        <form action="{{ route('pegawai.destroy', $pegawai->id) }}" method="POST" class="d-inline"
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
