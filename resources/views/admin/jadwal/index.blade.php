@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Form Tambah Jadwal -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">Buat Jadwal Kegiatan</div>
            <div class="card-body">
                <form action="{{ route('admin.jadwal.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label>Posyandu</label>
                        <select name="posyandu_id" class="form-control">
                            @foreach($posyandus as $p) <option value="{{ $p->id }}">{{ $p->nama_posyandu }}</option> @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="Balita">Balita</option>
                            <option value="Lansia">Lansia</option>
                        </select>
                    </div>
                    <div class="mb-2"><label>Tanggal</label><input type="date" name="tgl_kegiatan" class="form-control" required></div>
                    <div class="row mb-2">
                        <div class="col"><label>Mulai</label><input type="time" name="jam_mulai" class="form-control" required></div>
                        <div class="col"><label>Selesai</label><input type="time" name="jam_selesai" class="form-control" required></div>
                    </div>
                    <div class="mb-2"><label>Lokasi</label><input type="text" name="lokasi" class="form-control" required></div>
                    <div class="mb-2"><label>Keterangan</label><textarea name="keterangan" class="form-control"></textarea></div>
                    <button class="btn btn-primary w-100">Simpan Jadwal</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Jadwal -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Jadwal Kegiatan Mendatang</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead><tr><th>Tgl</th><th>Posyandu</th><th>Kategori</th><th>Jam</th><th>Lokasi</th></tr></thead>
                    <tbody>
                        @foreach($jadwals as $j)
                        <tr>
                            <td>{{ $j->tgl_kegiatan }}</td>
                            <td>{{ $j->posyandu->nama_posyandu }}</td>
                            <td><span class="badge bg-{{ $j->kategori == 'Balita' ? 'info' : 'success' }}">{{ $j->kategori }}</span></td>
                            <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                            <td>{{ $j->lokasi }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
