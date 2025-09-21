@extends('layouts.layout')

@section('content')
<div class="container">
    <h3>Tambah Gaji Pegawai</h3>

    <form action="{{ route('gaji.store') }}" method="POST">
        @csrf

        {{-- Pilih Pegawai --}}
        <div class="mb-3">
            <label for="id_pegawai" class="form-label">Pilih Pegawai</label>
            <select name="id_pegawai" id="id_pegawai" class="form-select" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach($pegawais as $pegawai)
                    <option value="{{ $pegawai->id }}" data-gajipokok="{{ $pegawai->gaji }}">
                        {{ $pegawai->nama }} (Rp {{ number_format($pegawai->gaji,0,',','.') }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Periode --}}
        <div class="mb-3">
            <label for="periode" class="form-label">Periode (YYYY-MM)</label>
            <input type="month" name="periode" id="periode" class="form-control" required>
        </div>

        {{-- Gaji Pokok --}}
        <div class="mb-3">
            <label for="gaji_pokok" class="form-label">Gaji Pokok</label>
            <input type="text" name="gaji_pokok" id="gaji_pokok" class="form-control" readonly>
        </div>

        {{-- Tunjangan --}}
        <div class="mb-3">
            <label for="tunjangan" class="form-label">Tunjangan</label>
            <input type="number" name="tunjangan" id="tunjangan" class="form-control" value="0" min="0">
        </div>

        {{-- Potongan --}}
        <div class="mb-3">
            <label for="potongan" class="form-label">Potongan</label>
            <input type="number" name="potongan" id="potongan" class="form-control" value="0" min="0">
        </div>

        {{-- Total Gaji --}}
        <div class="mb-3">
            <label for="gaji_total" class="form-label">Total Gaji</label>
            <input type="text" name="gaji_total" id="gaji_total" class="form-control" readonly>
        </div>

        <button type="submit" class="btn btn-success">Simpan Gaji</button>
        <a href="{{ route('gaji.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
$(function(){
    // Set gaji pokok saat pilih pegawai
    $('#id_pegawai, #tunjangan, #potongan').on('change keyup', function(){
        let gajiPokok = parseFloat($('#id_pegawai option:selected').data('gajipokok')) || 0;
        let tunjangan = parseFloat($('#tunjangan').val()) || 0;
        let potongan = parseFloat($('#potongan').val()) || 0;
        $('#gaji_pokok').val(gajiPokok);
        $('#gaji_total').val(gajiPokok + tunjangan - potongan);
    });
});
</script>
@endsection
