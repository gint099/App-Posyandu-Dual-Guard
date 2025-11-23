<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemeriksaanBalita extends Model
{
    use HasFactory;

    protected $fillable = [
        'balita_id',
        'user_id', // ID Kader yang menginput
        'tgl_pemeriksaan',
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'status_gizi',
        'vitamin',
        'imunisasi',
        'catatan',
    ];

    // Relasi: Data ini milik satu Balita
    public function balita()
    {
        return $this->belongsTo(Balita::class);
    }

    // Relasi: Data ini diinput oleh satu Kader
    public function kader()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
