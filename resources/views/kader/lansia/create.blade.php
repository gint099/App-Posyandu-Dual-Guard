@extends('layouts.app')
@section('content')
<div class="card border-0 shadow-sm" style="max-width: 800px;">
    <div class="card-header bg-white"><h5>Tambah Data Lansia</h5></div>
    <div class="card-body">
        <form action="{{ route('lansia.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6"><label>NIK</label><input type="number" name="nik" class="form-control" required></div>
                <div class="col-md-6"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><label>Tgl Lahir</label><input type="date" name="tgl_lahir" class="form-control" required></div>
                <div class="col-md-6">
                     <label>Jenis Kelamin</label>
                     <select name="jenis_kelamin" class="form-select"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
                </div>
            </div>
            <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"></textarea></div>
            <div class="mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control"></div>
            <div class="mb-3">
                <label>Posyandu</label>
                <select name="posyandu_id" class="form-select">
                    @foreach($posyandus as $p) <option value="{{ $p->id }}">{{ $p->nama_posyandu }}</option> @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
        </form>
    </div>
</div>
@endsection
