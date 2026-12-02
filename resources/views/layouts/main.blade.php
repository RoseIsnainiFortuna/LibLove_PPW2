<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Katalog Buku')</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">
</head>

<body class="@yield('body_class')">

    <header class="navbar">

        <div class="container nav-content">

            <a href="{{ route('home') }}" class="logo" aria-label="LibLove - Beranda">
                <img src="{{ asset('images/liblove-logo.png') }}" alt="LibLove">
            </a>

            <nav class="nav-menu">
                @if (request()->routeIs('home'))
                    <a href="{{ route('buku.index') }}">Explore</a>
                    @guest
                        <a href="{{ url('/login') }}" class="nav-login">Login</a>
                    @else
                        <a href="{{ route('profile') }}" class="nav-login">Profil</a>
                    @endguest
                @else
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('buku.index') }}">Katalog</a>
                    <a href="{{ url('/about') }}">Tentang Kami</a>
                    @guest
                        <a href="{{ url('/login') }}" class="nav-login">Login</a>
                    @else
                        <a href="{{ route('profile') }}">Profil</a>
                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button type="submit" class="nav-logout">Logout</button>
                        </form>
                    @endguest
                @endif
            </nav>

        </div>

    </header>


    <main>
    @if (session('success'))
        <div class="container">
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="container">
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        </div>
    @endif

    @yield('content')
    </main>


    <footer class="footer">

        <div class="container">

            <p>
                &copy; {{ date('Y') }} Sistem Informasi Katalog Buku
            </p>

            <p>
                ppw lanjut by Roseif
            </p>

        </div>

    </footer>


    <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>