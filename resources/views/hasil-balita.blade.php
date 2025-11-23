@extends('layouts.main')

@section('content')
<div class="row">
    <!-- Profil Singkat -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-solid fa-baby fa-2x"></i>
                </div>
                <h4 class="fw-bold">{{ $balita->nama }}</h4>
                <span class="badge bg-info text-dark">BALITA</span>
                <hr>
                <ul class="list-group list-group-flush text-start">
                    <li class="list-group-item"><strong>Umur:</strong> {{ \Carbon\Carbon::parse($balita->tgl_lahir)->age }} Tahun</li>
                    <li class="list-group-item"><strong>Ortu:</strong> {{ $balita->nama_orangtua }}</li>
                    <li class="list-group-item"><strong>Posyandu:</strong> {{ $balita->posyandu->nama_posyandu }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fa-solid fa-clipboard-list"></i> Riwayat Pemeriksaan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>BB (kg)</th>
                                <th>TB (cm)</th>
                                <th>Ket.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($balita->pemeriksaans as $data)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($data->tgl_pemeriksaan)->translatedFormat('d M Y') }}</td>
                                <td>{{ $data->berat_badan }}</td>
                                <td>{{ $data->tinggi_badan }}</td>
                                <td>{{ $data->catatan ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada data pemeriksaan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
