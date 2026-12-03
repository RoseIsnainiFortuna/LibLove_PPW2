@extends('layouts.workspace')

@section('title', 'Dashboard Admin - LibLove')
@section('workspace_title', 'Dashboard Admin')
@section('workspace_subtitle', 'Ringkasan dan pengelolaan koleksi LibLove.')

@section('workspace_content')
<section class="admin-dashboard">
    <div class="admin-welcome-panel">
        <div class="admin-welcome-copy">
            <span class="catalog-eyebrow">RUANG KELOLA LIBLOVE</span>
            <h2>Halo, {{ auth()->user()->name }}!</h2>
            <p>Kelola koleksi buku dan pantau ketersediaannya dari satu tempat.</p>
            <div class="admin-welcome-actions">
                <a href="{{ route('buku.create') }}" class="admin-primary-action"><span aria-hidden="true">+</span> Tambah buku</a>
                <a href="{{ route('buku.index') }}" class="admin-secondary-action">Lihat katalog <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="admin-welcome-art" aria-hidden="true">
            <span class="admin-art-book admin-art-book-one">KOLEKSI</span>
            <span class="admin-art-book admin-art-book-two">LIBLOVE</span>
            <span class="admin-art-sparkle">✳</span>
        </div>
    </div>

    <div class="admin-metric-grid">
        <article class="admin-metric-card metric-total">
            <span class="admin-metric-icon" aria-hidden="true">▤</span>
            <p>Total koleksi buku</p>
            <strong>{{ number_format($totalBuku) }}</strong>
            <small>Seluruh buku dalam katalog</small>
        </article>
        <article class="admin-metric-card metric-available">
            <span class="admin-metric-icon" aria-hidden="true">✓</span>
            <p>Buku tersedia</p>
            <strong>{{ number_format($bukuTersedia) }}</strong>
            <small>Siap dipinjam anggota</small>
        </article>
        <article class="admin-metric-card metric-borrowed">
            <span class="admin-metric-icon" aria-hidden="true">↗</span>
            <p>Sedang dipinjam</p>
            <strong>{{ number_format($bukuDipinjam) }}</strong>
            <small>Belum dikembalikan</small>
        </article>
        <article class="admin-metric-card metric-category">
            <span class="admin-metric-icon" aria-hidden="true">◈</span>
            <p>Kategori buku</p>
            <strong>{{ number_format($totalKategori) }}</strong>
            <small>Jenis koleksi berbeda</small>
        </article>
    </div>

    <section class="admin-recent-panel">
        <div class="admin-recent-heading">
            <div>
                <span class="catalog-eyebrow">PEMBARUAN KOLEKSI</span>
                <h2>Buku terbaru</h2>
                <p>Lima buku terakhir yang ditambahkan ke LibLove.</p>
            </div>
            <a href="{{ route('buku.index') }}" class="admin-view-all">Semua buku <span aria-hidden="true">→</span></a>
        </div>

        @if ($bukuTerbaru->isNotEmpty())
            <div class="admin-book-list">
                @foreach ($bukuTerbaru as $book)
                    <article class="admin-book-row">
                        <span class="admin-book-mark" aria-hidden="true">L</span>
                        <span class="admin-book-copy">
                            <strong>{{ $book->judul }}</strong>
                            <small>{{ $book->penulis }} <span>·</span> {{ $book->kategori }}</small>
                        </span>
                        <span class="status {{ $book->status === 'Tersedia' ? 'available' : 'borrowed' }}">{{ $book->status }}</span>
                    </article>
                @endforeach
            </div>
        @else
            <div class="admin-empty-books">
                <span aria-hidden="true">▤</span>
                <p>Belum ada buku di katalog.</p>
                <a href="{{ route('buku.create') }}">Tambahkan buku pertama</a>
            </div>
        @endif
    </section>
</section>
@endsection
