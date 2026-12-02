@extends('layouts.main')

@section('title', 'Hasil Pencarian Buku')

@section('content')
<section class="page-header">
    <div class="container">
        <span class="badge">PENCARIAN KOLEKSI</span>
        <h1>Hasil Pencarian Buku</h1>
        <p>Cari buku berdasarkan judul atau nama penulis.</p>
    </div>
</section>

<section class="catalog-section">
    <div class="container">
        <form class="search-box" method="GET" action="{{ route('buku.search') }}">
            <label for="kata">Kata kunci:</label>
            <input
                type="text"
                name="kata"
                id="kata"
                value="{{ $cari }}"
                placeholder="Masukkan judul atau nama penulis..."
            >
            <button type="submit">Cari</button>
        </form>

        @if ($books->count())
            <div class="alert alert-success" role="status">
                Ditemukan <strong>{{ $books->total() }}</strong> data dengan kata:
                <strong>{{ $cari }}</strong>
            </div>

            <div class="book-grid">
                @foreach ($books as $book)
                    <div class="book-card">
                        <div class="book-cover">
                            <span class="book-icon">📚</span>
                            <span class="book-category">{{ $book->kategori }}</span>
                        </div>
                        <div class="book-info">
                            <h3>{{ $book->judul }}</h3>
                            <p class="book-author">✍️ {{ $book->penulis }}</p>
                            <p class="book-year">
                                Tanggal terbit:
                                {{ $book->tgl_terbit ? $book->tgl_terbit->format('d/m/Y') : 'Belum diisi' }}
                            </p>
                            <p class="book-description">{{ $book->deskripsi }}</p>
                            <div class="book-bottom">
                                <span class="status {{ $book->status === 'Tersedia' ? 'available' : 'borrowed' }}">
                                    {{ $book->status }}
                                </span>
                                <span class="book-category-text">{{ $book->kategori }}</span>
                                <span class="book-price">
                                    Rp {{ number_format($book->harga, 2, ',', '.') }}
                                </span>
                            </div>
                            <div class="book-actions">
                                <a href="{{ route('buku.edit', $book->id) }}" class="btn btn-edit">Edit</a>
                                <form action="{{ route('buku.destroy', $book->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?');"
                                        type="submit"
                                        class="btn btn-danger"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="catalog-pagination">
                {{ $books->links() }}
            </div>
        @else
            <div class="alert alert-warning" role="status">
                <h2>Data tidak ditemukan</h2>
                <p>Tidak ada buku yang cocok dengan kata “{{ $cari }}”.</p>
                <a href="{{ url('/katalog') }}" class="btn btn-warning">Kembali ke katalog</a>
            </div>
        @endif
    </div>
</section>
@endsection
