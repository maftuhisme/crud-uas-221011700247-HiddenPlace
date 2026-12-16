<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HiddenPlace - Temukan Destinasi Tersembunyi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8faf8;
        }

        .navbar {
            background: #18392b;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(rgba(12, 35, 24, .75), rgba(12, 35, 24, .75)),
                        url('https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 110px 0;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
        }

        .section-title {
            color: #18392b;
            font-weight: bold;
        }

        .wisata-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: .3s;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .wisata-card:hover {
            transform: translateY(-6px);
        }

        .wisata-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .badge-kategori {
            background: #dcecdf;
            color: #18392b;
        }

        footer {
            background: #18392b;
            color: white;
            padding: 25px 0;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            HiddenPlace.
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto align-items-lg-center gap-2">

                <a class="nav-link active" href="{{ route('home') }}">
                    Beranda
                </a>

                <a class="nav-link" href="#destinasi">
                    Destinasi
                </a>

                <a class="btn btn-outline-light btn-sm px-3"
                   href="{{ route('login') }}">
                    Login Admin
                </a>

            </div>
        </div>

    </div>
</nav>

<section class="hero">
    <div class="container text-center">

        <h1>Temukan Tempat Tersembunyi</h1>

        <p class="mt-3">
            Jelajahi destinasi menarik dan temukan pengalaman
            perjalanan yang berbeda bersama HiddenPlace.
        </p>

        <a href="#destinasi" class="btn btn-light btn-lg mt-3">
            Jelajahi Sekarang
        </a>

    </div>
</section>

<section class="container py-5" id="destinasi">

    <div class="text-center mb-4">
        <h2 class="section-title">Jelajahi Destinasi</h2>

        <p class="text-muted">
            Temukan berbagai tempat menarik untuk perjalanan berikutnya.
        </p>
    </div>

    <form action="{{ route('home') }}" method="GET" class="mb-5">
        <div class="row justify-content-center g-2">

            <div class="col-md-6">
                <input type="text"
                       name="q"
                       class="form-control form-control-lg"
                       placeholder="Cari nama wisata atau lokasi..."
                       value="{{ request('q') }}">
            </div>

            <div class="col-md-2">
                <button type="submit"
                        class="btn btn-success btn-lg w-100">
                    Cari
                </button>
            </div>

        </div>
    </form>

    <div class="row g-4">

        @forelse($wisatas as $wisata)

            <div class="col-md-6 col-lg-4">

                <div class="card wisata-card h-100">

                    <img src="{{ $wisata->gambar
                        ? asset('storage/'.$wisata->gambar)
                        : 'https://placehold.co/600x400?text=HiddenPlace' }}"
                         alt="{{ $wisata->nama_wisata }}">

                    <div class="card-body">

                        <span class="badge badge-kategori mb-2">
                            {{ $wisata->kategori }}
                        </span>

                        <h5 class="fw-bold">
                            {{ $wisata->nama_wisata }}
                        </h5>

                        <p class="text-muted mb-2">
                            📍 {{ $wisata->lokasi }}
                        </p>

                        <p class="fw-semibold text-success">
                            {{ $wisata->harga_tiket == 0
                                ? 'Gratis'
                                : 'Rp '.number_format($wisata->harga_tiket, 0, ',', '.') }}
                        </p>

                        <a href="{{ route('public.wisata.show', $wisata->id) }}"
                           class="btn btn-outline-success w-100">
                            Lihat Detail
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">
                <h5>Belum Ada Destinasi</h5>
                <p class="text-muted">
                    Data wisata akan ditampilkan di sini.
                </p>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $wisatas->links() }}
    </div>

</section>

<footer>
    <div class="container text-center">
        <h5 class="fw-bold">HiddenPlace.</h5>

        <p class="mb-0">
            Temukan tempat baru, ciptakan cerita.
            © {{ date('Y') }} HiddenPlace.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
