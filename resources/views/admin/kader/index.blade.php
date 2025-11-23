@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning">Tambah Akun Kader</div>
            <div class="card-body">
                <form action="{{ route('admin.kader.store') }}" method="POST">
                    @csrf
                    <div class="mb-2"><label>Nama</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-2"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-2"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="mb-2"><label>No HP</label><input type="text" name="no_telp" class="form-control"></div>
                    <div class="mb-2">
                        <label>Jabatan</label>
                        <select name="jabatan" class="form-control">
                            <option>Ketua Kader</option>
                            <option>Anggota</option>
                        </select>
                    </div>
                    <button class="btn btn-warning w-100">Buat Akun</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Kader Aktif</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead><tr><th>Nama</th><th>Email</th><th>Jabatan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($kaders as $k)
                        <tr>
                            <td>{{ $k->name }}</td>
                            <td>{{ $k->email }}</td>
                            <td>{{ $k->jabatan }}</td>
                            <td>
                                <form action="{{ route('admin.kader.delete', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kader ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
