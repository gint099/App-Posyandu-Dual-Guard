<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lansia extends Model
{
    use HasFactory;

    protected $fillable = [
        'posyandu_id',
        'nik',
        'nama',
        'alamat',
        'tgl_lahir',
        'jenis_kelamin',
        'no_hp',
    ];

    // Relasi: Lansia terdaftar di satu Posyandu
    public function posyandu()
    {
        return $this->belongsTo(Posyandu::class);
    }

    // Relasi: Lansia punya banyak riwayat pemeriksaan
    public function pemeriksaans()
    {
        return $this->hasMany(PemeriksaanLansia::class);
    }
}
