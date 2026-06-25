<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data UKM</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        h2 { text-align: center; margin-bottom: 20px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Data Unit Kegiatan Mahasiswa (UKM)</h2>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Nama UKM</th>
                <th width="65%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ukms as $u)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $u->nama_ukm }}</td>
                <td>{{ $u->deskripsi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
