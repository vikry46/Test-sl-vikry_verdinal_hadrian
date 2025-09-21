<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gaji extends Model
{
    use HasFactory;

    protected $table = 'gajis';
    
    // Primary key menggunakan UUID
    protected $primaryKey = 'id';
    public $incrementing = false; 
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'id_pegawai',
        'periode',
        'gaji_pokok',
        'tunjangan',
        'potongan',
        'gaji_total',
    ];

    // Generate UUID otomatis saat create
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    // Relasi ke Pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id');
    }
}
