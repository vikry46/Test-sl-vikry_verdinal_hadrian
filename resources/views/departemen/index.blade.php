@extends('layouts.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Data Departemen</h1>
    <a href="{{ route('departemen.create') }}" class="btn btn-primary">Tambah Departemen</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nama Departemen</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($departemens as $departemen)
            @if($departemen->delete == 0)
            <tr>
                <td>{{ $departemen->nama_departemen }}</td>
                <td>
                    <a href="{{ route('departemen.edit', $departemen->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('departemen.destroy', $departemen->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus departemen ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endif
        @endforeach
    </tbody>
</table>
@endsection