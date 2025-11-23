<?php

namespace App\Exports;

use App\Models\PemeriksaanBalita;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PemeriksaanBalitaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Mengambil data pemeriksaan beserta relasi balita & kader
        return PemeriksaanBalita::with(['balita', 'kader'])->get();
    }

    // Mengatur Judul Kolom di Excel
    public function headings(): array
    {
        return [
            'Tanggal Periksa',
            'NIK Balita',
            'Nama Balita',
            'Berat Badan (kg)',
            'Tinggi Badan (cm)',
            'Status Gizi',
            'Pemeriksa (Kader)',
        ];
    }

    // Memetakan data agar sesuai kolom
    public function map($pemeriksaan): array
    {
        return [
            $pemeriksaan->tgl_pemeriksaan,
            " " . $pemeriksaan->balita->nik,
            $pemeriksaan->balita->nama,
            $pemeriksaan->berat_badan,
            $pemeriksaan->tinggi_badan,
            $pemeriksaan->status_gizi,
            $pemeriksaan->kader->name ?? '-',
        ];
    }
}
