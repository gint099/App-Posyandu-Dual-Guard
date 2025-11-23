@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Dashboard Admin Kelurahan</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body">
                    <h5><i class="fa-solid fa-baby"></i> Balita</h5>
                    <h3>{{ $stats['total_balita'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white mb-3">
                <div class="card-body">
                    <h5><i class="fa-solid fa-person-cane"></i> Lansia</h5>
                    <h3>{{ $stats['total_lansia'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark mb-3">
                <div class="card-body">
                    <h5><i class="fa-solid fa-user-nurse"></i> Kader</h5>
                    <h3>{{ $stats['total_kader'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white mb-3">
                <div class="card-body">
                    <h5><i class="fa-solid fa-house-medical"></i> Posyandu</h5>
                    <h3>{{ $stats['total_posyandu'] }}</h3>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fa-solid fa-file-export"></i> Pusat Laporan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Laporan Balita -->
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-primary">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-primary">Laporan Pemeriksaan Balita</h5>
                                        <p class="card-text text-muted">Export data penimbangan dan imunisasi balita.</p>
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('admin.laporan.balita.excel') }}" class="btn btn-success">
                                                <i class="fa-solid fa-file-excel"></i> Download Excel
                                            </a>
                                            <a href="{{ route('admin.laporan.balita.pdf') }}" class="btn btn-danger">
                                                <i class="fa-solid fa-file-pdf"></i> Download PDF
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Laporan Lansia (Placeholder jika belum dibuat) -->
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-success">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-success">Laporan Pemeriksaan Lansia</h5>
                                        <p class="card-text text-muted">Export data tensi dan kesehatan lansia.</p>
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('admin.laporan.lansia.excel') }}" class="btn btn-success">
                                                <i class="fa-solid fa-file-excel"></i> Download Excel
                                            </a>
                                            <a href="{{ route('admin.laporan.lansia.pdf') }}" class="btn btn-danger">
                                                <i class="fa-solid fa-file-pdf"></i> Download PDF
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
