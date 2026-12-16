<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Wisata | HiddenPlace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f3;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #18392b;
        }

        .form-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .page-title {
            color: #18392b;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            HiddenPlace.
        </a>

        <a href="{{ route('admin.wisata.index') }}"
           class="btn btn-outline-light btn-sm">
            Kembali
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="page-title">Tambah Data Wisata</h2>
        <p class="text-muted">
            Masukkan informasi destinasi wisata baru.
        </p>
    </div>

    <div class="card form-card p-4">

        <form action="{{ route('admin.wisata.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Wisata</label>
                <input type="text"
                       name="nama_wisata"
                       class="form-control"
                       value="{{ old('nama_wisata') }}"
                       placeholder="Masukkan nama wisata"
                       required>

                @error('nama_wisata')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Wisata</label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/*"
                       required>

                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

                @error('gambar')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text"
                       name="lokasi"
                       class="form-control"
                       value="{{ old('lokasi') }}"
                       placeholder="Contoh: Bogor, Jawa Barat"
                       required>

                @error('lokasi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number"
                           name="harga_tiket"
                           class="form-control"
                           value="{{ old('harga_tiket') }}"
                           min="0"
                           placeholder="Contoh: 25000"
                           required>

                    @error('harga_tiket')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Operasional</label>
                    <input type="text"
                           name="jam_operasional"
                           class="form-control"
                           value="{{ old('jam_operasional') }}"
                           placeholder="Contoh: 08.00 - 17.00 WIB"
                           required>

                    @error('jam_operasional')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Wisata</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Alam" @selected(old('kategori') == 'Alam')>Alam</option>
                    <option value="Pantai" @selected(old('kategori') == 'Pantai')>Pantai</option>
                    <option value="Pegunungan" @selected(old('kategori') == 'Pegunungan')>Pegunungan</option>
                    <option value="Sejarah" @selected(old('kategori') == 'Sejarah')>Sejarah</option>
                    <option value="Kuliner" @selected(old('kategori') == 'Kuliner')>Kuliner</option>
                    <option value="Budaya" @selected(old('kategori') == 'Budaya')>Budaya</option>
                    <option value="Lainnya" @selected(old('kategori') == 'Lainnya')>Lainnya</option>
                </select>

                @error('kategori')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi Wisata</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="5"
                          placeholder="Ceritakan informasi mengenai destinasi wisata..."
                          required>{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-success px-4">
                Simpan Data
            </button>

            <a href="{{ route('admin.wisata.index') }}"
               class="btn btn-secondary px-4">
                Batal
            </a>

        </form>

    </div>

</div>

</body>
</html>
