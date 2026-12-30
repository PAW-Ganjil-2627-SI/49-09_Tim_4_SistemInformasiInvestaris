<!DOCTYPE html>
<html lang="en" data-bs-theme = "light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>daftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow-sm p-5 gap-6" style="width: 100%; max-width: 380px;">
        <h4 class="text-center mb-4">Daftar</h4>

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('sukses'))
            <div class="alert alert-success py-2">
                {{ session('sukses') }}
            </div>
        @endif

        <form class="d-flex gap-2 flex-column" method="POST" action="{{ route('daftar.post') }}">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input id="nama" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Buat Akun</button>
        </form>
        <div class="mx-auto">
            Sudah Punya akun?
            <a href="{{route('login')}}">Login</a>
        </div>
    </div>

</body>
</html>
