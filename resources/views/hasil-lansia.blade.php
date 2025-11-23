@extends('layouts.main')

@section('content')
<div class="row">
    <!-- Profil Singkat -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-solid fa-person-cane fa-2x"></i>
                </div>
                <h4 class="fw-bold">{{ $lansia->nama }}</h4>
                <span class="badge bg-success">LANSIA</span>
                <hr>
                <ul class="list-group list-group-flush text-start">
                    <li class="list-group-item"><strong>Umur:</strong> {{ \Carbon\Carbon::parse($lansia->tgl_lahir)->age }} Tahun</li>
                    <li class="list-group-item"><strong>Alamat:</strong> {{ $lansia->alamat }}</li>
                    <li class="list-group-item"><strong>Posyandu:</strong> {{ $lansia->posyandu->nama_posyandu }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fa-solid fa-heart-pulse"></i> Riwayat Kesehatan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Tensi</th>
                                <th>Gula Darah</th>
                                <th>Keluhan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lansia->pemeriksaans as $data)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($data->tgl_pemeriksaan)->translatedFormat('d M Y') }}</td>
                                <td>{{ $data->tensi_sistolik }}/{{ $data->tensi_diastolik }}</td>
                                <td>{{ $data->gula_darah }} mg/dL</td>
                                <td>{{ $data->keluhan ?? '-' }}</td>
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
