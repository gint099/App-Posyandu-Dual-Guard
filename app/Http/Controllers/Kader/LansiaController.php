<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Models\Lansia;
use App\Models\Posyandu;
use App\Models\PemeriksaanLansia; // Jangan lupa import ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LansiaController extends Controller
{
    public function index()
    {
        $lansias = Lansia::with('posyandu')->latest()->paginate(10);
        return view('kader.lansia.index', compact('lansias'));
    }

    public function create()
    {
        $posyandus = Posyandu::all();
        return view('kader.lansia.create', compact('posyandus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:lansias,nik|numeric',
            'nama' => 'required',
            'posyandu_id' => 'required',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ]);

        Lansia::create($request->all());
        return redirect()->route('lansia.index')->with('success', 'Data Lansia berhasil ditambahkan!');
    }

    // Halaman Detail + Form Input Pemeriksaan
    public function show($id)
    {
        $lansia = Lansia::with(['pemeriksaans' => function ($q) {
            $q->latest(); // Urutkan pemeriksaan dari yang terbaru
        }])->findOrFail($id);

        return view('kader.lansia.show', compact('lansia'));
    }

    // Proses Simpan Pemeriksaan Lansia
    public function storePemeriksaan(Request $request, $id)
    {
        $request->validate([
            'tgl_pemeriksaan' => 'required|date',
            'berat_badan' => 'required|numeric',
            'tensi_sistolik' => 'required|numeric',
            'tensi_diastolik' => 'required|numeric',
        ]);

        PemeriksaanLansia::create([
            'lansia_id' => $id,
            'user_id' => Auth::id(), // ID Kader yang login
            'tgl_pemeriksaan' => $request->tgl_pemeriksaan,
            'berat_badan' => $request->berat_badan,
            'tensi_sistolik' => $request->tensi_sistolik,
            'tensi_diastolik' => $request->tensi_diastolik,
            'gula_darah' => $request->gula_darah,
            'kolesterol' => $request->kolesterol,
            'asam_urat' => $request->asam_urat,
            'keluhan' => $request->keluhan,
            'obat_diberikan' => $request->obat_diberikan,
        ]);

        return back()->with('success', 'Data pemeriksaan lansia berhasil disimpan!');
    }
}
