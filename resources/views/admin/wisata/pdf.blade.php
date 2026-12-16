<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Wisata</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
        }

        p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #555;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #dcecdf;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA WISATA HIDDENPLACE</h2>

    <p>
        Tanggal Cetak: {{ date('d-m-Y') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Wisata</th>
                <th>Lokasi</th>
                <th>Harga Tiket</th>
                <th>Jam Operasional</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($wisatas as $wisata)
                <tr>
                    <td>{{ $wisata->id }}</td>
                    <td>{{ $wisata->nama_wisata }}</td>
                    <td>{{ $wisata->lokasi }}</td>
                    <td>
                        {{ $wisata->harga_tiket == 0
                            ? 'Gratis'
                            : 'Rp '.number_format($wisata->harga_tiket, 0, ',', '.') }}
                    </td>
                    <td>{{ $wisata->jam_operasional }}</td>
                    <td>{{ $wisata->kategori }}</td>
                    <td>{{ $wisata->deskripsi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
