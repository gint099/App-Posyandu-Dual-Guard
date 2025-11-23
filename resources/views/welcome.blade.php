@extends('layouts.main')

@section('content')
<div class="row justify-content-center align-items-center" style="height: 70vh;">
    <div class="col-md-6 text-center">
        <div class="card shadow-lg border-0 rounded-4 p-4">
            <div class="card-body">
                <i class="fa-solid fa-user-doctor fa-4x text-primary mb-3"></i>
                <h2 class="fw-bold text-dark mb-2">Cek Data Kesehatan</h2>
                <p class="text-muted mb-4">Masukkan NIK Pasien (Balita / Lansia) untuk melihat riwayat pemeriksaan.</p>

                <form action="{{ route('cari.pasien') }}" method="GET">
                    <div class="input-group input-group-lg mb-3">
                        <input type="text" name="nik" class="form-control" placeholder="Nomor Induk Kependudukan (16 Digit)" required maxlength="16">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-search"></i> Cari
                        </button>
                    </div>
                </form>

                <div class="mt-3 text-start">
                    <small class="text-muted"><i class="fa-solid fa-info-circle"></i> Data yang ditampilkan meliputi: Riwayat berat badan, tensi, dan jadwal posyandu.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
