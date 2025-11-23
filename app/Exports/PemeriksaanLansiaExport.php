<?php

namespace App\Exports;

use App\Models\PemeriksaanLansia;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PemeriksaanLansiaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Mengambil data pemeriksaan beserta relasi lansia & kader
        return PemeriksaanLansia::with(['lansia', 'kader'])->get();
    }

    // Mengatur Judul Kolom di Excel
    public function headings(): array
    {
        return [
            'Tanggal Periksa',
            'NIK Lansia',
            'Nama Lansia',
            'Tensi Sistolik (atas)',
            'Tensi Diastolik (bawah)',
            'Gula Darah (mg/dL)',
            'Berat Badan (kg)',
            'Pemeriksa (Kader)',
        ];
    }

    // Memetakan data agar sesuai kolom
    public function map($pemeriksaan): array
    {
        return [
            $pemeriksaan->tgl_pemeriksaan,
            " " . $pemeriksaan->lansia->nik,
            $pemeriksaan->lansia->nama,
            $pemeriksaan->tensi_sistolik,
            $pemeriksaan->tensi_diastolik,
            $pemeriksaan->gula_darah,
            $pemeriksaan->berat_badan,
            $pemeriksaan->kader->name ?? '-',
        ];
    }
}
