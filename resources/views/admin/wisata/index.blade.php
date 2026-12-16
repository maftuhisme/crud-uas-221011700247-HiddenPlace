<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wisata | HiddenPlace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f3;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #18392b;
        }

        .page-title {
            color: #18392b;
            font-weight: bold;
        }

        .table-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .wisata-image {
            width: 75px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
        }

        .dataTables_wrapper {
            padding-top: 10px;
        }

        table.dataTable {
            width: 100% !important;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            HiddenPlace.
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="page-title">Data Wisata</h2>
            <p class="text-muted mb-0">
                Kelola seluruh destinasi wisata HiddenPlace.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                Dashboard
            </a>

            <a href="{{ route('admin.wisata.pdf') }}" class="btn btn-danger">
                Export PDF
            </a>

            <a href="{{ route('admin.wisata.create') }}" class="btn btn-success">
                + Tambah Wisata
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card table-card p-3">

        <div class="table-responsive">
            <table id="tabelWisata" class="table table-hover table-striped align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Nama Wisata</th>
                        <th>Lokasi</th>
                        <th>Harga Tiket</th>
                        <th>Jam Operasional</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($wisatas as $wisata)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($wisata->gambar)
                                    <img
                                        src="{{ asset('storage/'.$wisata->gambar) }}"
                                        class="wisata-image"
                                        alt="{{ $wisata->nama_wisata }}"
                                    >
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>

                            <td>{{ $wisata->nama_wisata }}</td>

                            <td>{{ $wisata->lokasi }}</td>

                            <td>
                                Rp{{ number_format($wisata->harga_tiket, 0, ',', '.') }}
                            </td>

                            <td>{{ $wisata->jam_operasional }}</td>

                            <td>
                                <span class="badge text-bg-success">
                                    {{ $wisata->kategori }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <a
                                        href="{{ route('admin.wisata.edit', ['wisata' => $wisata->id]) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.wisata.destroy', ['wisata' => $wisata->id]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data wisata ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($wisatas->isEmpty())
            <div class="text-center text-muted py-3">
                Belum ada data wisata.
            </div>
        @endif

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tabelWisata').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data wisata",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>

</body>
</html>
