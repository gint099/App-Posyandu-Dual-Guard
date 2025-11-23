<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'posyandu_id',
        'kategori', // Balita / Lansia
        'tgl_kegiatan',
        'jam_mulai',
        'jam_selesai',
        'lokasi',
        'keterangan',
    ];

    public function posyandu()
    {
        return $this->belongsTo(Posyandu::class);
    }
}
