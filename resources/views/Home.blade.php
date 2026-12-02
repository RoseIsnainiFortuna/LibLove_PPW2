@extends('layouts.main')

@section('title', 'LibLove - Temukan Cerita Favoritmu')
@section('body_class', 'home-page')

@section('content')
<section class="home-hero">
    <div class="home-hero-copy">
        <span class="home-eyebrow">RUANG BACA DIGITAL LIBLOVE</span>
        <h1>Setiap buku,<br><em>sebuah dunia baru.</em></h1>
        <p>Temukan Buku Favoritmu dari koleksi pilihan kami. Jelajahi cerita, pengetahuan, dan inspirasi dalam satu tempat.</p>
        <a href="{{ route('buku.index') }}" class="home-cta">Jelajahi katalog <span aria-hidden="true">→</span></a>
        <div class="home-reader-note">
            <span class="home-reader-dots"><i></i><i></i><i></i></span>
            <span>Koleksi bacaan untuk setiap rasa ingin tahu</span>
        </div>
    </div>
    <div class="home-hero-art" aria-label="Ilustrasi buku-buku LibLove">
        <div class="hero-orbit hero-orbit-one"></div>
        <div class="hero-orbit hero-orbit-two"></div>
        <div class="hero-book hero-book-back"><span>RUANG<br>UNTUK<br>BERPIKIR</span></div>
        <div class="hero-book hero-book-middle"><span>THE ART<br>OF STORIES</span></div>
        <div class="hero-book hero-book-front"><span>CERITA<br>YANG<br>TINGGAL</span></div>
        <div class="hero-sparkle sparkle-one">✳</div>
        <div class="hero-sparkle sparkle-two">✦</div>
        <div class="hero-art-caption">Buka halaman.<br>Mulai perjalanan.</div>
    </div>
</section>

<section class="home-intro">
    <div class="home-section-heading">
        <span class="home-eyebrow">MENGAPA LIBLOVE</span>
        <h2>Temukan bacaan dengan<br>cara yang lebih menyenangkan.</h2>
        <p>Semua yang kamu butuhkan untuk memilih buku berikutnya, dirancang sederhana dan nyaman.</p>
    </div>
    <div class="home-feature-grid">
        <article class="home-feature-card feature-blue">
            <span class="home-feature-icon">⌕</span>
            <h3>Mudah ditemukan</h3>
            <p>Cari buku berdasarkan judul atau penulis, lalu saring koleksi sesuai minatmu.</p>
            <a href="{{ route('buku.index') }}">Cari buku <span aria-hidden="true">↗</span></a>
        </article>
        <article class="home-feature-card feature-butter">
            <span class="home-feature-icon">▤</span>
            <h3>Koleksi tertata</h3>
            <p>Lihat kategori, detail, dan ketersediaan buku dalam katalog yang rapi.</p>
            <a href="{{ route('buku.index') }}">Lihat katalog <span aria-hidden="true">↗</span></a>
        </article>
        <article class="home-feature-card feature-choco">
            <span class="home-feature-icon">♡</span>
            <h3>Ruang untuk semua</h3>
            <p>Jelajahi koleksi dan temukan bacaan yang cocok untuk perjalananmu.</p>
            <a href="{{ url('/about') }}">Tentang LibLove <span aria-hidden="true">↗</span></a>
        </article>
    </div>
</section>

<section class="home-bottom-cta">
    <div>
        <span class="home-eyebrow">SIAP MENEMUKAN CERITAMU?</span>
        <h2>Satu buku bisa mengubah harimu.</h2>
    </div>
    <a href="{{ route('buku.index') }}" class="home-cta">Explore katalog <span aria-hidden="true">→</span></a>
</section>
@endsection
