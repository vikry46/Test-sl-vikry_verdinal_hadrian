@extends('layouts.layout')

@section('content')
<div class="container">
    <h3>Edit Gaji Pegawai</h3>

    <form action="{{ route('gaji.update', $gaji->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Pilih Pegawai --}}
        <div class="mb-3">
            <label for="id_pegawai" class="form-label">Pilih Pegawai</label>
            <select name="id_pegawai" id="id_pegawai" class="form-select" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach($pegawais as $pegawai)
                    <option value="{{ $pegawai->id }}" 
                        data-gajipokok="{{ $pegawai->jabatan->gaji }}"
                        {{ $pegawai->id == $gaji->id_pegawai ? 'selected' : '' }}>
                        {{ $pegawai->nama }} (Rp {{ number_format($pegawai->jabatan->gaji,0,',','.') }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Periode --}}
        <div class="mb-3">
            <label for="periode" class="form-label">Periode (YYYY-MM)</label>
            <input type="month" name="periode" id="periode" 
                   class="form-control" value="{{ $gaji->periode }}" required>
        </div>

        {{-- Gaji Pokok --}}
        <div class="mb-3">
            <label for="gaji_pokok" class="form-label">Gaji Pokok</label>
            <input type="text" name="gaji_pokok" id="gaji_pokok" 
                   class="form-control" value="{{ $gaji->gaji_pokok }}" readonly>
        </div>

        {{-- Tunjangan --}}
        <div class="mb-3">
            <label for="tunjangan" class="form-label">Tunjangan</label>
            <input type="number" name="tunjangan" id="tunjangan" 
                   class="form-control" value="{{ $gaji->tunjangan }}" min="0">
        </div>

        {{-- Potongan --}}
        <div class="mb-3">
            <label for="potongan" class="form-label">Potongan</label>
            <input type="number" name="potongan" id="potongan" 
                   class="form-control" value="{{ $gaji->potongan }}" min="0">
        </div>

        {{-- Total Gaji --}}
        <div class="mb-3">
            <label for="gaji_total" class="form-label">Total Gaji</label>
            <input type="text" name="gaji_total" id="gaji_total" 
                   class="form-control" value="{{ $gaji->gaji_total }}" readonly>
        </div>

        <button type="submit" class="btn btn-success">Update Gaji</button>
        <a href="{{ route('gaji.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
$(function(){
    // Hitung ulang saat pilih pegawai / input tunjangan / potongan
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
