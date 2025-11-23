@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Balita</h3>
    <a href="{{ route('balita.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Balita</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>JK</th>
                    <th>Umur</th>
                    <th>Orang Tua</th>
                    <th>Posyandu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($balitas as $balita)
                <tr>
                    <td>{{ $balita->nik }}</td>
                    <td>{{ $balita->nama }}</td>
                    <td>{{ $balita->jenis_kelamin }}</td>
                    <td>{{ \Carbon\Carbon::parse($balita->tgl_lahir)->age }} Th</td>
                    <td>{{ $balita->nama_orangtua }}</td>
                    <td>{{ $balita->posyandu->nama_posyandu }}</td>
                    <td>
                        <a href="{{ route('balita.show', $balita->id) }}" class="btn btn-sm btn-info text-white">
                            <i class="fa-solid fa-stethoscope"></i> Periksa
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $balitas->links() }}
    </div>
</div>
@endsection
