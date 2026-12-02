@extends('layouts.workspace')

@section('title', 'Katalog Buku - LibLove')
@section('workspace_title', 'Katalog Buku')
@section('workspace_subtitle', 'Temukan cerita dan pengetahuan untuk perjalananmu berikutnya.')

@section('workspace_content')
<section class="catalog-workspace">
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="catalog-welcome">
        <div>
            <span class="catalog-eyebrow">RUANG BACA LIBLOVE</span>
            <h2>Jelajahi koleksi.</h2>
            <p>{{ $totalBuku }} buku siap menemani rasa ingin tahumu.</p>
        </div>
        <div class="catalog-welcome-mark" aria-hidden="true">Baca<br>lebih<br>jauh<span>↗</span></div>
    </div>

    <section class="catalog-filter-panel" aria-label="Pencarian dan filter katalog">
        <form method="GET" action="{{ route('buku.index') }}" class="catalog-filter-form">
            <label class="catalog-search">
                <span aria-hidden="true">⌕</span>
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari judul atau penulis..." aria-label="Cari judul atau penulis">
            </label>

            <details class="catalog-select catalog-dropdown" name="catalog-filter">
                <summary aria-label="Pilih kategori">
                    <span>{{ $kategoriTerpilih ?: 'Semua kategori' }}</span>
                    <span class="catalog-dropdown-chevron" aria-hidden="true">⌄</span>
                </summary>
                <div class="catalog-dropdown-menu">
                    <a href="{{ route('buku.index', ['search' => $search, 'penulis' => $nama_penulis, 'status' => $statusTerpilih]) }}" @class(['selected' => !$kategoriTerpilih])>Semua kategori</a>
                    @foreach ($kategori as $item)
                        <a href="{{ route('buku.index', ['search' => $search, 'penulis' => $nama_penulis, 'kategori' => $item->kategori, 'status' => $statusTerpilih]) }}" @class(['selected' => $kategoriTerpilih === $item->kategori])>{{ $item->kategori }}</a>
                    @endforeach
                </div>
            </details>

            <details class="catalog-select catalog-dropdown" name="catalog-filter">
                <summary aria-label="Pilih penulis">
                    <span>{{ $nama_penulis ?: 'Semua penulis' }}</span>
                    <span class="catalog-dropdown-chevron" aria-hidden="true">⌄</span>
                </summary>
                <div class="catalog-dropdown-menu">
                    <a href="{{ route('buku.index', ['search' => $search, 'kategori' => $kategoriTerpilih, 'status' => $statusTerpilih]) }}" @class(['selected' => !$nama_penulis])>Semua penulis</a>
                    @foreach ($penulis as $item)
                        <a href="{{ route('buku.index', ['search' => $search, 'penulis' => $item->penulis, 'kategori' => $kategoriTerpilih, 'status' => $statusTerpilih]) }}" @class(['selected' => $nama_penulis === $item->penulis])>{{ $item->penulis }}</a>
                    @endforeach
                </div>
            </details>

            <details class="catalog-select catalog-dropdown" name="catalog-filter">
                <summary aria-label="Pilih status ketersediaan">
                    <span>{{ $statusTerpilih ?: 'Semua status' }}</span>
                    <span class="catalog-dropdown-chevron" aria-hidden="true">⌄</span>
                </summary>
                <div class="catalog-dropdown-menu">
                    <a href="{{ route('buku.index', ['search' => $search, 'penulis' => $nama_penulis, 'kategori' => $kategoriTerpilih]) }}" @class(['selected' => !$statusTerpilih])>Semua status</a>
                    @foreach ($statusBuku as $item)
                        <a href="{{ route('buku.index', ['search' => $search, 'penulis' => $nama_penulis, 'kategori' => $kategoriTerpilih, 'status' => $item->status]) }}" @class(['selected' => $statusTerpilih === $item->status])>{{ $item->status }}</a>
                    @endforeach
                </div>
            </details>

            <button type="submit" class="catalog-filter-button">Terapkan</button>
            @if ($search || $nama_penulis || $kategoriTerpilih || $statusTerpilih)
                <a href="{{ route('buku.index') }}" class="catalog-reset">Hapus filter</a>
            @endif
        </form>
    </section>

    <div class="catalog-results-heading">
        <div>
            <h2>Koleksi pilihan</h2>
            <p>Menampilkan {{ $books->firstItem() ?? 0 }}–{{ $books->lastItem() ?? 0 }} dari {{ $books->total() }} buku</p>
        </div>
        @if (auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('buku.create') }}" class="catalog-add-button"><span aria-hidden="true">+</span> Tambah buku</a>
        @endif
    </div>

    <div class="book-grid catalog-book-grid" id="bookGrid">
        @forelse ($books as $book)
            <article class="book-card catalog-book-card">
                <div class="book-cover catalog-book-cover">
                    @if ($book->gambar)
                        <img src="{{ asset('storage/' . $book->gambar) }}" alt="Sampul buku {{ $book->judul }}" class="book-cover-image">
                    @else
                        <div class="catalog-cover-placeholder" aria-hidden="true">
                            <span class="catalog-cover-emblem">L</span>
                            <span class="catalog-cover-title">{{ $book->judul }}</span>
                            <span class="catalog-cover-author">{{ $book->penulis }}</span>
                        </div>
                    @endif
                    <span class="book-category">{{ $book->kategori }}</span>
                </div>
                <div class="book-info catalog-book-info">
                    <p class="catalog-book-meta">{{ $book->kategori }} <span>·</span> {{ $book->tgl_terbit ? $book->tgl_terbit->format('Y') : 'Tahun tidak tersedia' }}</p>
                    <h3>{{ $book->judul }}</h3>
                    <p class="book-author">Oleh {{ $book->penulis }}</p>
                    <p class="book-description">{{ $book->deskripsi ?: 'Jelajahi informasi lengkap buku ini di koleksi LibLove.' }}</p>
                    <div class="catalog-book-footer">
                        <span class="status {{ $book->status === 'Tersedia' ? 'available' : 'borrowed' }}">{{ $book->status }}</span>
                        <span class="book-price">Rp {{ number_format($book->harga, 0, ',', '.') }}</span>
                    </div>
                    @if ($book->status === 'Tersedia')
                        @auth
                            @if (auth()->user()->role === 'user')
                                <form action="{{ route('buku.pinjam', $book) }}" method="POST" class="catalog-borrow-form">
                                    @csrf
                                    <button type="submit" class="catalog-borrow-button">Pinjam buku</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ url('/login') }}" class="catalog-borrow-button">Login untuk meminjam</a>
                        @endauth
                    @endif
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <div class="book-actions catalog-book-actions">
                            <a href="{{ route('buku.edit', $book->id) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('buku.destroy', $book->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?');" type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="catalog-empty">
                <span aria-hidden="true">⌕</span>
                <h3>Buku belum ditemukan</h3>
                <p>Coba ubah kata pencarian atau filter yang dipilih.</p>
                <a href="{{ route('buku.index') }}">Lihat semua koleksi</a>
            </div>
        @endforelse
    </div>

    <div class="catalog-pagination">
        {{ $books->links() }}
    </div>
</section>
@endsection
