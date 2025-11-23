<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Balita;
use App\Models\Lansia;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function search(Request $request)
    {
        $request->validate([
            'nik' => 'required|numeric|digits:16'
        ]);

        $nik = $request->nik;

        // 1. Cek di tabel Balita (Load relasi pemeriksaans)
        $balita = Balita::with(['pemeriksaans' => function ($q) {
            $q->latest()->limit(12); // Ambil 12 pemeriksaan terakhir
        }, 'posyandu'])->where('nik', $nik)->first();

        if ($balita) {
            return view('hasil-balita', compact('balita'));
        }

        // 2. Cek di tabel Lansia (Load relasi pemeriksaans)
        $lansia = Lansia::with(['pemeriksaans' => function ($q) {
            $q->latest()->limit(12);
        }, 'posyandu'])->where('nik', $nik)->first();

        if ($lansia) {
            return view('hasil-lansia', compact('lansia'));
        }

        // 3. Jika tidak ditemukan
        return back()->with('error', 'Data Pasien dengan NIK tersebut tidak ditemukan.');
    }
}
