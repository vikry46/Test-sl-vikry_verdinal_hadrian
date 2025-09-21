@extends('layouts.layout')

@section('content')
<div class="container">
    <h3>Absensi Karyawan</h3>

    {{-- Form Absensi --}}
    <div class="card mb-4 p-3">
        <div class="mb-3">
            <label for="pegawai" class="form-label">Pilih Pegawai</label>
            <select id="pegawai" class="form-select w-50">
                @foreach($pegawais as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <button id="mulai" class="btn btn-success me-2">Mulai</button>
            <button id="selesai" class="btn btn-danger">Selesai</button>
        </div>

        <div class="mt-3">
            <p>Jam Masuk: <span id="jamMasuk" class="badge bg-primary">-</span></p>
            <p>Jam Keluar: <span id="jamKeluar" class="badge bg-secondary">-</span></p>
            <p>Total Jam: <span id="totalJam" class="badge bg-info">-</span></p>
        </div>
    </div>

    {{-- Form Pencarian --}}
    <div class="card mb-3 p-3">
        <form method="GET" action="{{ route('absensi.index') }}" class="row g-3 align-items-end">
            <div class="col-auto">
                <label for="nama" class="form-label">Nama Pegawai</label>
                <input type="text" class="form-control" name="nama" id="nama" value="{{ request('nama') }}">
            </div>
            <div class="col-auto">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" id="tanggal" value="{{ request('tanggal') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('absensi.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Tabel Absensi --}}
    <div class="card p-3">
        <h5>Daftar Absensi</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Total Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absensis as $absen)
                <tr id="absen-{{ $absen->id_absensi }}">
                    <td>{{ $absen->pegawai->nama }}</td>
                    <td>{{ $absen->tanggal }}</td>
                    <td class="jam-masuk">{{ $absen->jam_masuk ?? '-' }}</td>
                    <td class="jam-keluar">{{ $absen->jam_keluar ?? '-' }}</td>
                    <td class="total-jam">{{ $absen->total_jam ?? '-' }}</td>
                    <td>
                        <form action="{{ route('absensi.destroy', $absen->id_absensi) }}" method="POST" class="hapus-absen-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- JS Libraries --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dayjs/1.11.9/dayjs.min.js"></script>

<script>
$(function() {

    // Mulai absen
    $('#mulai').click(function() {
        let id_karyawan = $('#pegawai').val();
        $('#mulai').prop('disabled', true);

        $.post("{{ route('absensi.mulai') }}", {id_karyawan: id_karyawan, _token: '{{ csrf_token() }}'}, function(data) {
            $('#jamMasuk').text(data.jam_masuk);
            $('#totalJam').text('-');

            let row = $('#absen-' + data.id_absensi);
            if(row.length) {
                row.find('.jam-masuk').text(data.jam_masuk);
                row.find('.jam-keluar').text('-');
                row.find('.total-jam').text('-');
            } else {
                let pegawaiNama = $('#pegawai option:selected').text();
                let newRow = `
                    <tr id="absen-${data.id_absensi}">
                        <td>${pegawaiNama}</td>
                        <td>${data.tanggal}</td>
                        <td class="jam-masuk">${data.jam_masuk}</td>
                        <td class="jam-keluar">-</td>
                        <td class="total-jam">-</td>
                        <td>
                            <form action="/absensi/${data.id_absensi}" method="POST" class="hapus-absen-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                `;
                $('table tbody').prepend(newRow);
            }
        }).always(() => { $('#mulai').prop('disabled', false); });
    });

    // Selesai absen
    $('#selesai').click(function() {
        let id_karyawan = $('#pegawai').val();
        $('#selesai').prop('disabled', true);

        $.post("{{ route('absensi.selesai') }}", {id_karyawan: id_karyawan, _token: '{{ csrf_token() }}'}, function(data) {
            $('#jamKeluar').text(data.jam_keluar);
            $('#totalJam').text(data.total_jam);

            let row = $('#absen-' + data.id_absensi);
            if(row.length) {
                row.find('.jam-keluar').text(data.jam_keluar);
                row.find('.total-jam').text(data.total_jam);
            }
        }).always(() => { $('#selesai').prop('disabled', false); });
    });

    // Konfirmasi hapus absensi
    $(document).on('submit', '.hapus-absen-form', function(e){
        e.preventDefault();
        let form = this;
        if(confirm('Apakah anda yakin akan menghapus absensi ini?')) {
            form.submit();
        }
    });

});
</script>
@endsection
