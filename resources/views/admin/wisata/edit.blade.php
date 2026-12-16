<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Wisata | HiddenPlace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f3; font-family: Arial, sans-serif; }
        .navbar { background: #18392b; }
        .form-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }
        .page-title { color: #18392b; font-weight: bold; }
        .form-label { font-weight: 600; }
        .preview-image {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">HiddenPlace.</a>
        <a href="{{ route('admin.wisata.index') }}" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container py-5">
    <div class="mb-4">
        <h2 class="page-title">Edit Data Wisata</h2>
        <p class="text-muted">Perbarui informasi destinasi wisata.</p>
    </div>

    <div class="card form-card p-4">
        <form action="{{ route('admin.wisata.update', ['wisata' => $wisata->id]) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Wisata</label>
                <input type="text" name="nama_wisata" class="form-control"
                       value="{{ old('nama_wisata', $wisata->nama_wisata) }}" required>
                @error('nama_wisata')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label>
                <div>
                    @if($wisata->gambar)
                        <img src="{{ asset('storage/'.$wisata->gambar) }}"
                             class="preview-image" alt="Gambar wisata">
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</small>
                @error('gambar')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control"
                       value="{{ old('lokasi', $wisata->lokasi) }}" required>
                @error('lokasi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number" name="harga_tiket" class="form-control"
                           value="{{ old('harga_tiket', $wisata->harga_tiket) }}"
                           min="0" required>
                    @error('harga_tiket')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Operasional</label>
                    <input type="text" name="jam_operasional" class="form-control"
                           value="{{ old('jam_operasional', $wisata->jam_operasional) }}"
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
                    @foreach(['Alam', 'Pantai', 'Pegunungan', 'Sejarah', 'Kuliner', 'Budaya', 'Lainnya'] as $kategori)
                        <option value="{{ $kategori }}"
                            @selected(old('kategori', $wisata->kategori) == $kategori)>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi Wisata</label>
                <textarea name="deskripsi" class="form-control" rows="5"
                          required>{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
            <a href="{{ route('admin.wisata.index') }}" class="btn btn-secondary px-4">Batal</a>
        </form>
    </div>
</div>

</body>
</html>
