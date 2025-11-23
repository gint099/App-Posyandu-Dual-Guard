@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Kolom Kiri: Form Input -->
    <div class="col-md-5">
        <div class="card mb-3 border-success">
            <div class="card-header bg-success text-white">
                Input Pemeriksaan Lansia: <strong>{{ $lansia->nama }}</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('lansia.periksa', $lansia->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label>Tanggal Periksa</label>
                        <input type="date" name="tgl_pemeriksaan" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label>Tensi Sistolik (Atas)</label>
                            <input type="number" name="tensi_sistolik" class="form-control" placeholder="120" required>
                        </div>
                        <div class="col">
                            <label>Tensi Diastolik (Bawah)</label>
                            <input type="number" name="tensi_diastolik" class="form-control" placeholder="80" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label>Gula Darah</label>
                            <input type="number" step="0.1" name="gula_darah" class="form-control">
                        </div>
                        <div class="col">
                            <label>Berat Badan</label>
                            <input type="number" step="0.1" name="berat_badan" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label>Keluhan</label>
                        <textarea name="keluhan" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Simpan Hasil</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Riwayat -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Riwayat Kesehatan</div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tensi</th>
                            <th>Gula</th>
                            <th>Keluhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lansia->pemeriksaans as $p)
                        <tr>
                            <td>{{ $p->tgl_pemeriksaan }}</td>
                            <td>{{ $p->tensi_sistolik }}/{{ $p->tensi_diastolik }}</td>
                            <td>{{ $p->gula_darah }}</td>
                            <td>{{ $p->keluhan }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
