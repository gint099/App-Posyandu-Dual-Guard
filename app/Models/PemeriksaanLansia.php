<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemeriksaanLansia extends Model
{
    use HasFactory;

    protected $fillable = [
        'lansia_id',
        'user_id',
        'tgl_pemeriksaan',
        'berat_badan',
        'tensi_sistolik',
        'tensi_diastolik',
        'gula_darah',
        'kolesterol',
        'asam_urat',
        'keluhan',
        'obat_diberikan',
    ];

    // Relasi: Data ini milik satu Lansia
    public function lansia()
    {
        return $this->belongsTo(Lansia::class);
    }

    // Relasi: Data ini diinput oleh satu Kader
    public function kader()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
