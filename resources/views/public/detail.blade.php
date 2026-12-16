<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $wisata->nama_wisata }} | HiddenPlace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6f3;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #18392b;
        }

        .detail-container {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .detail-image {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 15px;
        }

        .title {
            color: #18392b;
            font-weight: bold;
        }

        .info-box {
            background: #f1f6f1;
            padding: 18px;
            border-radius: 12px;
            height: 100%;
        }

        .info-label {
            color: #718078;
            font-size: 14px;
        }

        .info-value {
            font-weight: bold;
            font-size: 17px;
            color: #18392b;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            HiddenPlace.
        </a>

        <a href="{{ route('home') }}"
           class="btn btn-outline-light btn-sm">
            Kembali ke Beranda
        </a>

    </div>
</nav>

<div class="container py-5">

    <a href="{{ route('home') }}"
       class="text-decoration-none text-success">
        ← Kembali ke daftar destinasi
    </a>

    <div class="detail-container mt-3">

        <div class="row g-4">

            <div class="col-lg-7">

                <img src="{{ $wisata->gambar
                    ? asset('storage/'.$wisata->gambar)
                    : 'https://placehold.co/900x600?text=HiddenPlace' }}"
                     class="detail-image"
                     alt="{{ $wisata->nama_wisata }}">

            </div>

            <div class="col-lg-5">

                <span class="badge bg-success mb-3">
                    {{ $wisata->kategori }}
                </span>

                <h1 class="title">
                    {{ $wisata->nama_wisata }}
                </h1>

                <p class="text-muted">
                    📍 {{ $wisata->lokasi }}
                </p>

                <hr>

                <h5 class="fw-bold mb-3">
                    Informasi Destinasi
                </h5>

                <div class="row g-3">

                    <div class="col-12">
                        <div class="info-box">
                            <div class="info-label">
                                Harga Tiket
                            </div>

                            <div class="info-value">
                                {{ $wisata->harga_tiket == 0
                                    ? 'Gratis'
                                    : 'Rp '.number_format($wisata->harga_tiket, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="info-box">
                            <div class="info-label">
                                Jam Operasional
                            </div>

                            <div class="info-value">
                                {{ $wisata->jam_operasional }}
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <hr class="my-4">

        <h4 class="title">
            Tentang Destinasi
        </h4>

        <p class="text-secondary mt-3"
           style="white-space: pre-line; line-height: 1.8;">
            {{ $wisata->deskripsi }}
        </p>

    </div>

</div>

<footer class="text-center text-muted py-4">
    © {{ date('Y') }} HiddenPlace. Temukan tempat baru, ciptakan cerita.
</footer>

</body>
</html>
