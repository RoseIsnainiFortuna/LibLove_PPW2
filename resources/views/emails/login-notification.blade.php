<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Anda berhasil login</title>
</head>
<body>
    <p>Halo {{ $user->name }},</p>

    <p>Anda berhasil login ke akun {{ config('app.name') }}.</p>
    <p>Waktu login: {{ now()->format('d-m-Y H:i:s') }}</p>

    <p>
        Jika Anda tidak merasa melakukan login ini, segera amankan akun Anda
        dengan mengganti kata sandi.
    </p>
</body>
</html>
