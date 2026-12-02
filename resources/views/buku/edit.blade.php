@extends('layouts.main')

@section('title', 'Edit Buku')

@section('content')
<section class="catalog-section edit-book-section">
    <div class="container">
        <div class="edit-book-heading">
            <div>
                <p class="edit-book-eyebrow">KELOLA KOLEKSI</p>
                <h1>Edit Buku</h1>
                <p>Perbarui informasi buku yang dipilih.</p>
            </div>
            <a href="{{ url('/katalog') }}" class="edit-back-link">Kembali ke katalog</a>
        </div>

        <form class="edit-book-form" method="POST" action="{{ route('buku.update', $book->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($book->gambar)
                <div class="edit-book-field">
                    <p>Gambar Saat Ini</p>
                        <img 
                        src="{{ asset('storage/' . $book->gambar) }}" 
                        alt="Gambar buku {{ $book->judul }}" class="edit-book-image">
                </div>
            @endif
            <div class="edit-book-fields">
                <div class="edit-book-field">
                    <label for="judul">Judul</label>
                    <input id="judul" type="text" name="judul" value="{{ old('judul', $book->judul) }}" required>
                    @error('judul') <span class="edit-field-error">{{ $message }}</span> @enderror
                </div>

                <div class="edit-book-field">
                    <label for="penulis">Penulis</label>
                    <input id="penulis" type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}" required>
                    @error('penulis') <span class="edit-field-error">{{ $message }}</span> @enderror
                </div>

                <div class="edit-book-field">
                    <label for="kategori">Kategori</label>
                    <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $book->kategori) }}" required>
                    @error('kategori') <span class="edit-field-error">{{ $message }}</span> @enderror
                </div>

                <div class="edit-book-field">
                    <label for="tgl_terbit">Tanggal Terbit</label>
                    <input id="tgl_terbit" type="date" name="tgl_terbit" value="{{ old('tgl_terbit', optional($book->tgl_terbit)->format('Y-m-d')) }}" required>
                    @error('tgl_terbit') <span class="edit-field-error">{{ $message }}</span> @enderror
                </div>

                <div class="edit-book-field">
                    <label for="harga">Harga</label>
                    <input id="harga" type="number" name="harga" min="0" step="0.01" value="{{ old('harga', $book->harga) }}" required>
                    @error('harga') <span class="edit-field-error">{{ $message }}</span> @enderror
                </div>
                <div class="edit-book-field">
                    <label for="gambar">Gambar buku</label>
                    <input id="gambar" type="file" name="gambar" accept="image/*">
                    @error('gambar') 
                    <span class="edit-field-error">{{ $message }}</span> 
                    @enderror
                    <small>Biarkan kosong jika tidak ingin mengubah gambar.</small>
                </div>
                <div class="edit-book-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Tersedia" {{ old('status', $book->status) === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Dipinjam" {{ old('status', $book->status) === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    </select>
                    @error('status') <span class="edit-field-error">{{ $message }}</span> @enderror
                </div>

                <div class="edit-book-field edit-book-field-full">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                    @error('deskripsi') <span class="edit-field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="edit-book-actions">
                <a href="{{ url('/katalog') }}" class="edit-cancel-button">Batal</a>
                <button type="submit" class="btn">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</section>
@endsection