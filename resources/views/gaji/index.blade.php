@extends('layouts.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Data Gaji Pegawai</h1>
        <a href="{{ route('gaji.create') }}" class="btn btn-primary">Tambah Gaji</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Pegawai</th>
                <th>Periode</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Total Gaji</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gajis as $gaji)
            <tr>
                <td>{{ $gaji->pegawai->nama }}</td>
                <td>{{ $gaji->periode }}</td>
                <td>Rp {{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($gaji->tunjangan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($gaji->potongan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($gaji->gaji_total, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('gaji.edit', $gaji->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    
                    <form action="{{ route('gaji.destroy', $gaji->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data gaji ini? Jika ya, data akan hilang. Jika tidak, data tetap aman.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach

            @if($gajis->isEmpty())
            <tr>
                <td colspan="7" class="text-center">Belum ada data gaji</td>
            </tr>
            @endif
        </tbody>
    </table>
@endsection
