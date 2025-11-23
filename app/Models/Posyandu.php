<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Posyandu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_posyandu',
        'lokasi',
        'rw',
    ];

    // Relasi: Satu Posyandu punya banyak Balita
    public function balitas()
    {
        return $this->hasMany(Balita::class);
    }

    // Relasi: Satu Posyandu punya banyak Lansia
    public function lansias()
    {
        return $this->hasMany(Lansia::class);
    }
}
