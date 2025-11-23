<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Balita extends Model
{
    use HasFactory;

    protected $fillable = [
        'posyandu_id',
        'nik',
        'nama',
        'tempat_lahir',
        'tgl_lahir',
        'jenis_kelamin',
        'nama_orangtua',
    ];

    // Relasi: Balita terdaftar di satu Posyandu
    public function posyandu()
    {
        return $this->belongsTo(Posyandu::class);
    }

    // Relasi: Balita punya banyak riwayat pemeriksaan
    public function pemeriksaans()
    {
        return $this->hasMany(PemeriksaanBalita::class);
    }
}
