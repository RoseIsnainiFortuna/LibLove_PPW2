<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Dashboard Admin</h1>
                <p class="mb-0">Selamat datang, {{ auth()->user()->name }}.</p>
            </div>
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">Logout</button>
            </form>
        </div>

        <a href="{{ route('buku.create') }}" class="btn btn-primary">Tambah buku</a>
        <a href="{{ route('buku.index') }}" class="btn btn-outline-primary">Lihat katalog</a>
    </main>
</body>

</html>
