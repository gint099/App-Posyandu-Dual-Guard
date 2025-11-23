<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pemeriksaan LANSIA</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 5px; }
        p { text-align: center; font-size: 14px; margin-top: 0; }
    </style>
</head>
<body>
    <h2>LAPORAN PEMERIKSAAN LANSIA</h2>
    <p>Sistem Informasi Posyandu Kelurahan</p>
    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Lansia</th>
                <th>Tensi Sistolik (atas)</th>
                <th>Tensi Diastolik (bawah)</th>
                <th>Gula Darah (mg/dL)</th>
                <th>Berat Badan (kg)</th>
                <th>Kader</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemeriksaans as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->tgl_pemeriksaan }}</td>
                <td>{{ $p->Lansia->nama }}</td>
                <td>{{ $p->tensi_sistolik }}</td>
                <td>{{ $p->tensi_diastolik }}</td>
                <td>{{ $p->gula_darah }}</td>
                <td>{{ $p->berat_badan }}</td>
                <td>{{ $p->kader->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <div style="text-align: right; font-size: 12px;">
        <p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>
    </div>
</body>
</html>
