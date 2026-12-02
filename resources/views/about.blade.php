@extends('layouts.workspace')

@section('title', 'Tentang Kami - LibLove')
@section('workspace_title', 'Tentang Kami')
@section('workspace_subtitle', 'Kenali ruang baca digital LibLove.')

@section('workspace_content')
<section class="about-workspace">
    <div class="about-intro-banner">
        <span class="catalog-eyebrow">CERITA DIMULAI DI SINI</span>
        <h2>Ruang kecil untuk<br><em>menjelajah dunia.</em></h2>
        <p>LibLove membantu pembaca menemukan koleksi buku dengan mudah—dari cerita yang menghibur hingga pengetahuan yang membuka perspektif baru.</p>
        <a href="{{ route('buku.index') }}" class="home-cta">Jelajahi katalog <span aria-hidden="true">→</span></a>
        <div class="about-banner-books" aria-hidden="true">
            <span>IDE</span><span>CERITA</span><span>ILMU</span>
        </div>
    </div>

    <div class="about-workspace-heading">
        <span class="catalog-eyebrow">APA YANG ADA DI LIBLOVE</span>
        <h2>Dibuat untuk pembaca.</h2>
    </div>
    <div class="about-workspace-grid">
        <article class="about-info-card">
            <span class="about-info-icon">⌕</span>
            <h3>Temukan lebih cepat</h3>
            <p>Cari koleksi berdasarkan judul dan penulis, lalu persempit pilihan dengan filter kategori maupun status buku.</p>
        </article>
        <article class="about-info-card">
            <span class="about-info-icon">▤</span>
            <h3>Informasi yang jelas</h3>
            <p>Setiap koleksi menampilkan informasi penting seperti penulis, kategori, tanggal terbit, harga, dan ketersediaan.</p>
        </article>
        <article class="about-info-card">
            <span class="about-info-icon">✳</span>
            <h3>Teknologi web</h3>
            <p>Dikembangkan menggunakan Laravel 10 dan Blade untuk pengalaman katalog digital yang sederhana dan mudah diakses.</p>
        </article>
    </div>
</section>
@endsection
