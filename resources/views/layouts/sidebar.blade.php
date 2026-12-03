<aside class="workspace-sidebar">
    <a href="{{ route('home') }}" class="workspace-brand" aria-label="LibLove - Beranda">
        <img src="{{ asset('images/liblove-logo.png') }}" alt="" class="workspace-brand-full">
        <img src="{{ asset('images/liblove-mark.png') }}" alt="" class="workspace-brand-symbol" aria-hidden="true">
    </a>

    <p class="workspace-nav-label">MENU</p>
    <nav class="workspace-nav" aria-label="Navigasi utama">
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="workspace-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="workspace-nav-icon" aria-hidden="true">▦</span>
                    <span>Dashboard Admin</span>
                </a>
            @endif
        @endauth
        <a href="{{ route('home') }}" class="workspace-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
            <span class="workspace-nav-icon" aria-hidden="true">⌂</span>
            <span>Home</span>
        </a>
        <a href="{{ route('buku.index') }}" class="workspace-nav-link {{ request()->routeIs('buku.index') ? 'active' : '' }}">
            <span class="workspace-nav-icon" aria-hidden="true">▤</span>
            <span>Katalog</span>
        </a>
        <a href="{{ route('about') }}" class="workspace-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
            <span class="workspace-nav-icon" aria-hidden="true">ⓘ</span>
            <span>Tentang Kami</span>
        </a>
    </nav>

    <div class="workspace-sidebar-bottom">
        @guest
            <a href="{{ url('/login') }}" class="workspace-nav-link">
                <span class="workspace-nav-icon" aria-hidden="true">↗</span>
                <span>Login</span>
            </a>
        @else
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="workspace-nav-link workspace-nav-button">
                    <span class="workspace-nav-icon" aria-hidden="true">↪</span>
                    <span>Logout</span>
                </button>
            </form>
        @endguest

        <a href="{{ auth()->check() ? route('profile') . '#settings' : url('/login') }}" class="workspace-nav-link">
            <span class="workspace-nav-icon" aria-hidden="true">⚙</span>
            <span>Pengaturan</span>
        </a>
    </div>
</aside>
