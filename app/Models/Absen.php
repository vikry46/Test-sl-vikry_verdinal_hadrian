<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Absen extends Model
{
    use HasFactory;

    protected $table = 'absens'; 

    protected $primaryKey = 'id_absensi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_absensi',
        'id_karyawan',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($absen) {
            $absen->id_absensi = (string) Str::uuid();
        });
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_karyawan', 'id');
    }
}
