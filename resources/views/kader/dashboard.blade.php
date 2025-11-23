@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fa-solid fa-baby"></i> Total Balita</h5>
                <h2 class="fw-bold">{{ $totalBalita }}</h2>
                <p class="card-text">Pasien Balita terdaftar.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fa-solid fa-person-cane"></i> Total Lansia</h5>
                <h2 class="fw-bold">{{ $totalLansia }}</h2>
                <p class="card-text">Pasien Lansia terdaftar.</p>
            </div>
        </div>
    </div>
</div>
<div class="alert alert-info">
    Selamat datang di Dashboard Kader. Silakan pilih menu di samping untuk mengelola data.
</div>
@endsection
