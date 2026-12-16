<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | HiddenPlace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f3;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #18392b;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: white;
        }

        .dashboard-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .welcome {
            color: #18392b;
            font-weight: bold;
        }

        .menu-card {
            transition: 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('admin.dashboard') }}">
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

    <div class="mb-4">
        <h2 class="welcome">Dashboard Administrator</h2>
        <p class="text-muted">
            Selamat datang di halaman pengelolaan HiddenPlace.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card dashboard-card p-4 menu-card">
                <h5 class="fw-bold">Data Wisata</h5>

                <p class="text-muted">
                    Kelola informasi destinasi wisata HiddenPlace.
                </p>

                <a href="{{ route('admin.wisata.index') }}"
                   class="btn btn-success">
                    Kelola Data Wisata
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dashboard-card p-4 menu-card">
                <h5 class="fw-bold">Halaman Publik</h5>

                <p class="text-muted">
                    Lihat tampilan website yang dapat diakses pengunjung.
                </p>

                <a href="{{ route('home') }}"
                   class="btn btn-outline-success">
                    Lihat Website
                </a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
