@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Lansia</h3>
    <a href="{{ route('lansia.create') }}" class="btn btn-success"><i class="fa-solid fa-plus"></i> Tambah Lansia</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Umur</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lansias as $l)
                <tr>
                    <td>{{ $l->nik }}</td>
                    <td>{{ $l->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($l->tgl_lahir)->age }} Th</td>
                    <td>{{ $l->alamat }}</td>
                    <td>
                        <a href="{{ route('lansia.show', $l->id) }}" class="btn btn-sm btn-info text-white">
                            <i class="fa-solid fa-stethoscope"></i> Periksa
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $lansias->links() }}
    </div>
</div>
@endsection
