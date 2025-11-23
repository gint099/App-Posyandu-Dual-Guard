<?php

namespace App\Http\Controllers\Kader;

use App\Models\Balita;
use App\Models\Posyandu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BalitaController extends Controller
{
    // 1. Tampilkan Daftar Balita
    public function index()
    {
        $balitas = Balita::with('posyandu')->latest()->paginate(10);
        return view('kader.balita.index', compact('balitas'));
    }

    // 2. Form Tambah Balita
    public function create()
    {
        $posyandus = Posyandu::all();
        return view('kader.balita.create', compact('posyandus'));
    }

    // 3. Simpan Data Balita
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:balitas,nik|numeric',
            'nama' => 'required',
            'posyandu_id' => 'required',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'nama_orangtua' => 'required',
        ]);

        Balita::create($request->all());

        return redirect()->route('balita.index')->with('success', 'Data Balita berhasil ditambahkan!');
    }

    // 4. Halaman Detail (Untuk Input Pemeriksaan nanti)
    public function show($id)
    {
        $balita = Balita::with('pemeriksaans')->findOrFail($id);
        return view('kader.balita.show', compact('balita'));
    }

    public function storePemeriksaan(Request $request, $id)
    {
        $request->validate([
            'tgl_pemeriksaan' => 'required|date',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
        ]);

        // Logika Sederhana Status Gizi (Bisa diperkompleks nanti)
        // Ini hanya contoh logika dummy
        $status = 'Baik';
        if ($request->berat_badan < 10) $status = 'Kurang';

        \App\Models\PemeriksaanBalita::create([
            'balita_id' => $id,
            'user_id' => Auth::id(),
            'tgl_pemeriksaan' => $request->tgl_pemeriksaan,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_kepala' => $request->lingkar_kepala,
            'status_gizi' => $status,
            'vitamin' => $request->vitamin,
            'imunisasi' => $request->imunisasi,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Pemeriksaan Balita berhasil disimpan!');
    }
}
