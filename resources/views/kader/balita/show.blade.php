@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Kolom Kiri: Profil & Form Input -->
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body text-center">
                <i class="fa-solid fa-baby fa-4x text-primary mb-2"></i>
                <h5>{{ $balita->nama }}</h5>
                <p class="text-muted">{{ $balita->nik }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white">Input Pemeriksaan Baru</div>
            <div class="card-body">
                <form action="{{ route('balita.periksa', $balita->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label>Tanggal</label>
                        <input type="date" name="tgl_pemeriksaan" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label>BB (kg)</label>
                            <input type="number" step="0.01" name="berat_badan" class="form-control" required>
                        </div>
                        <div class="col">
                            <label>TB (cm)</label>
                            <input type="number" step="0.01" name="tinggi_badan" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label>Lingkar Kepala (cm)</label>
                        <input type="number" step="0.1" name="lingkar_kepala" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label>Vitamin/Imunisasi</label>
                        <input type="text" name="imunisasi" class="form-control" placeholder="Contoh: Vit A Merah">
                    </div>
                    <div class="mb-2">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Riwayat -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Riwayat Pemeriksaan</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>BB</th>
                            <th>TB</th>
                            <th>Imunisasi</th>
                            <th>Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($balita->pemeriksaans as $p)
                        <tr>
                            <td>{{ $p->tgl_pemeriksaan }}</td>
                            <td>{{ $p->berat_badan }} kg</td>
                            <td>{{ $p->tinggi_badan }} cm</td>
                            <td>{{ $p->imunisasi ?? '-' }}</td>
                            <td>{{ $p->kader->name ?? 'Kader' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
