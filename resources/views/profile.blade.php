@extends('layouts.workspace')

@section('title', 'Profil Saya - LibLove')
@section('workspace_title', 'Profil')
@section('workspace_subtitle', 'Kelola informasi akun dan preferensi tampilanmu.')

@section('workspace_content')
<section class="profile-workspace">
    <div class="profile-overview-card">
        <div class="profile-avatar-large">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <h2>{{ auth()->user()->name }}</h2>
        <p>{{ auth()->user()->email }}</p>
        <span class="profile-member-badge">{{ auth()->user()->role === 'admin' ? 'Admin LibLove' : 'Anggota LibLove' }}</span>
        <a href="{{ route('buku.index') }}" class="profile-explore-link">Jelajahi katalog <span aria-hidden="true">→</span></a>
    </div>

    @if (auth()->user()->role === 'user')
        <div class="profile-loans-panel">
            <div class="profile-settings-heading">
                <div>
                    <span class="catalog-eyebrow">KOLEKSI YANG DIPINJAM</span>
                    <h2>Peminjaman saya</h2>
                </div>
                <span class="profile-loan-count">{{ $borrowings->count() }} buku</span>
            </div>
            @forelse ($borrowings as $borrowing)
                <div class="profile-loan-row">
                    <span class="profile-loan-icon" aria-hidden="true">▤</span>
                    <span class="profile-setting-copy">
                        <strong>{{ $borrowing->book->judul }}</strong>
                        <small>{{ $borrowing->book->penulis }} · Dipinjam {{ $borrowing->borrowed_at->format('d/m/Y') }}</small>
                    </span>
                    <span class="status borrowed">Dipinjam</span>
                    <form method="POST" action="{{ route('peminjaman.kembalikan', $borrowing) }}" class="profile-return-form">
                        @csrf
                        <button type="submit" class="profile-return-button">Kembalikan</button>
                    </form>
                </div>
            @empty
                <p class="profile-loans-empty">Belum ada buku yang dipinjam. <a href="{{ route('buku.index') }}">Jelajahi katalog</a></p>
            @endforelse
        </div>
    @endif

    <div class="profile-settings-panel" id="settings">
        <div class="profile-settings-heading">
            <div>
                <span class="catalog-eyebrow">AKUN DAN PREFERENSI</span>
                <p class="profile-dashboard-label">Dashboard Akun</p>
                <h2>Pengaturan profil</h2>
            </div>
        </div>

        <div class="profile-setting-row">
            <span class="profile-setting-icon">♙</span>
            <span class="profile-setting-copy"><strong>Informasi akun</strong><small>Nama dan email yang digunakan untuk masuk</small></span>
            <span class="profile-setting-value">{{ auth()->user()->name }}</span>
        </div>
        <div class="profile-setting-row">
            <span class="profile-setting-icon">文</span>
            <span class="profile-setting-copy"><strong>Bahasa</strong><small>Bahasa antarmuka LibLove</small></span>
            <span class="profile-setting-value">Indonesia</span>
        </div>
        <div class="profile-setting-row">
            <span class="profile-setting-icon">◐</span>
            <span class="profile-setting-copy"><strong>Tampilan</strong><small>Palet warna ruang baca</small></span>
            <span class="profile-color-swatches" aria-label="Biru, butter, cokelat"><i></i><i></i><i></i></span>
        </div>
        <div class="profile-setting-row">
            <span class="profile-setting-icon">↪</span>
            <span class="profile-setting-copy"><strong>Keluar dari akun</strong><small>Akhiri sesi LibLove pada perangkat ini</small></span>
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="profile-logout-button">Logout <span aria-hidden="true">→</span></button>
            </form>
        </div>
    </div>
</section>
@endsection
