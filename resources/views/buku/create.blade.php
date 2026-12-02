@extends('layouts.main')

@section('title', 'Tambah Buku')

@section('content')
<section class="catalog-section">
<div class="container">
    <h1>Tambah Buku</h1>
    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form class="edit-book-form" method="post" action="{{ route('buku.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="edit-book-fields">
        <div class="edit-book-field">
            <label for="judul">Judul</label>
            <input id="judul" type="text" name="judul" value="{{ old('judul') }}" required>
            @error('judul') <span class="edit-field-error">{{ $message }}</span> @enderror
        </div>
        <div class="edit-book-field">
            <label for="penulis">Penulis</label>
            <input id="penulis" type="text" name="penulis" value="{{ old('penulis') }}" required>
            @error('penulis') <span class="edit-field-error">{{ $message }}</span> @enderror
        </div>
        <div class="edit-book-field">
            <label for="kategori">Kategori</label>
            <input id="kategori" type="text" name="kategori" value="{{ old('kategori') }}" required>
            @error('kategori') <span class="edit-field-error">{{ $message }}</span> @enderror
        </div>
        <div class="edit-book-field">
            <label for="tgl_terbit">Tanggal Terbit</label>
            <input id="tgl_terbit" type="date" name="tgl_terbit" value="{{ old('tgl_terbit') }}" required>
            @error('tgl_terbit') <span class="edit-field-error">{{ $message }}</span> @enderror
        </div>
        <div class="edit-book-field">
            <label for="harga">Harga</label>
            <input id="harga" type="number" name="harga" min="0" step="0.01" value="{{ old('harga') }}" required>
            @error('harga') <span class="edit-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="edit-book-field">
            <label for="gambar">Gambar buku</label>
            <input id="gambar" type="file" name="gambar" accept="image/*">
            @error('gambar') 
            <span class="edit-field-error">{{ $message }}</span> 
            @enderror
        </div>
        
        <div class="edit-book-field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Tersedia" {{ old('status', 'Tersedia') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Dipinjam" {{ old('status') === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
            </select>
            @error('status') <span class="edit-field-error">{{ $message }}</span> @enderror
        </div>
        <div class="edit-book-field edit-book-field-full">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <span class="edit-field-error">{{ $message }}</span> @enderror
        </div>
        </div>
        <div class="edit-book-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ url('/katalog') }}" class="edit-cancel-button">Batal</a>
        </div>
    </form>
</div>
</section>
@endsection