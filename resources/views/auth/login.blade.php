<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | HiddenPlace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f3;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        .brand {
            color: #18392b;
            font-weight: bold;
        }

        .btn-login {
            background: #18392b;
            color: white;
        }

        .btn-login:hover {
            background: #24563f;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h2 class="brand">HiddenPlace.</h2>
        <p class="text-muted">Login Administrator</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                value="{{ old('username') }}"
                placeholder="Masukkan username"
                required
                autofocus
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="remember" value="1"
                   class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-login w-100 py-2">
            Login
        </button>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="text-decoration-none">
                Kembali ke halaman utama
            </a>
        </div>
    </form>

</div>

</body>
</html>
