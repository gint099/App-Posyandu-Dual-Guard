<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Balita;
use App\Models\Jadwal;
use App\Models\Lansia;
use App\Models\Posyandu;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PemeriksaanBalita;
use App\Models\PemeriksaanLansia;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PemeriksaanBalitaExport;
use App\Exports\PemeriksaanLansiaExport;
use App\Exports\PemeriksaanLansisExport;

class AdminController extends Controller
{
    // 1. Dashboard Admin
    public function index()
    {
        $stats = [
            'total_balita' => Balita::count(),
            'total_lansia' => Lansia::count(),
            'total_kader'  => User::count(),
            'total_posyandu' => Posyandu::count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    // 2. Manajemen Kader
    public function listKader()
    {
        $kaders = User::latest()->get();
        return view('admin.kader.index', compact('kaders'));
    }

    public function storeKader(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'jabatan' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_telp' => $request->no_telp,
            'jabatan' => $request->jabatan,
        ]);

        return back()->with('success', 'Akun Kader berhasil dibuat!');
    }

    public function deleteKader($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Akun Kader dihapus.');
    }

    // 3. Manajemen Jadwal
    public function listJadwal()
    {
        $jadwals = Jadwal::with('posyandu')->latest()->get();
        $posyandus = Posyandu::all();
        return view('admin.jadwal.index', compact('jadwals', 'posyandus'));
    }

    public function storeJadwal(Request $request)
    {
        $request->validate([
            'posyandu_id' => 'required',
            'kategori' => 'required',
            'tgl_kegiatan' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'lokasi' => 'required',
        ]);

        Jadwal::create($request->all());

        return back()->with('success', 'Jadwal kegiatan berhasil ditambahkan!');
    }

    // === FITUR EXPORT BALITA ===

    public function exportBalitaExcel()
    {
        return Excel::download(new PemeriksaanBalitaExport, 'laporan_balita.xlsx');
    }

    public function exportBalitaPdf()
    {
        $pemeriksaans = PemeriksaanBalita::with(['balita', 'kader'])->latest()->get();

        $pdf = Pdf::loadView('exports.balita_pdf', compact('pemeriksaans'));
        // Set ukuran kertas (opsional)
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('laporan_balita.pdf');
    }

    // === FITUR EXPORT LANSIA ===

    public function exportLansiaExcel()
    {
        return Excel::download(new PemeriksaanLansiaExport, 'laporan_lansia.xlsx');
    }

    public function exportLansiaPdf()
    {
        $pemeriksaans = PemeriksaanLansia::with(['lansia', 'kader'])->latest()->get();

        $pdf = Pdf::loadView('exports.lansia_pdf', compact('pemeriksaans'));
        // Set ukuran kertas (opsional)
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('laporan_lansia.pdf');
    }
}
