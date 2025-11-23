@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 800px;">
    <div class="card-header bg-white">
        <h5 class="mb-0">Tambah Data Balita Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('balita.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>NIK Balita</label>
                    <input type="number" name="nik" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Nama Orang Tua (Ibu)</label>
                    <input type="text" name="nama_orangtua" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Lokasi Posyandu</label>
                <select name="posyandu_id" class="form-select" required>
                    @foreach($posyandus as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_posyandu }} ({{ $p->lokasi }})</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ route('balita.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
