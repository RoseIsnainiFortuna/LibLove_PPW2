<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
   public function index(Request $request)
{
    $search = trim((string) $request->query('search', ''));
    $nama_penulis = $request->query('penulis', '');
    $kategoriTerpilih = $request->query('kategori', '');
    $statusTerpilih = $request->query('status', '');

    $books = Book::query()
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($bookQuery) use ($search) {
                $bookQuery->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('penulis', 'like', '%' . $search . '%');
            });
        })
        ->when($nama_penulis !== '', function ($query) use ($nama_penulis) {
            $query->where('penulis', $nama_penulis);
        })
        ->when($kategoriTerpilih !== '', function ($query) use ($kategoriTerpilih) {
            $query->where('kategori', $kategoriTerpilih);
        })
        ->when($statusTerpilih !== '', function ($query) use ($statusTerpilih) {
            $query->where('status', $statusTerpilih);
        })
        ->orderByDesc('id')
        ->paginate(9)
        ->withQueryString();

    $penulis = Book::select('penulis')->distinct()->orderBy('penulis')->get();
    $kategori = Book::select('kategori')->distinct()->orderBy('kategori')->get();
    $statusBuku = Book::select('status')->distinct()->orderBy('status')->get();

    $totalBuku = Book::count();
    $totalHarga = Book::sum('harga');
    $hargaTertinggi = Book::max('harga');
    $hargaTerendah = Book::min('harga');

    return view('katalog', compact(
        'books',
        'penulis',
        'kategori',
        'statusBuku',
        'nama_penulis',
        'kategoriTerpilih',
        'statusTerpilih',
        'search',
        'totalBuku',
        'totalHarga',
        'hargaTertinggi',
        'hargaTerendah'
    ));

}

    public function search(Request $request)
    {
        $cari = trim((string) $request->query('kata', ''));

        $books = Book::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($bookQuery) use ($cari) {
                    $bookQuery->where('judul', 'like', '%' . $cari . '%')
                        ->orWhere('penulis', 'like', '%' . $cari . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('buku.search', compact('books', 'cari'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedBookData($request);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('cover', 'public');
        }
        Book::create($data);

        return redirect('/katalog')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('buku.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validatedBookData($request);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('cover', 'public');
        }
        $book->update($data);

        if ($data['status'] === 'Tersedia') {
            $book->activeBorrowing()->update(['returned_at' => now()]);
        }

        return redirect('/katalog')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect('/katalog')->with('success', 'Data buku berhasil dihapus.');
    }

    private function validatedBookData(Request $request): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'tgl_terbit' => ['required', 'date_format:Y-m-d'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Tersedia,Dipinjam'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ], [
            'judul.required' => 'Judul buku wajib diisi.',
            'judul.string' => 'Judul buku harus berupa teks.',
            'judul.max' => 'Judul buku maksimal 255 karakter.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'penulis.string' => 'Nama penulis harus berupa teks.',
            'penulis.max' => 'Nama penulis maksimal 255 karakter.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.string' => 'Kategori harus berupa teks.',
            'kategori.max' => 'Kategori maksimal 255 karakter.',
            'tgl_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tgl_terbit.date_format' => 'Tanggal terbit harus berupa tanggal yang valid.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'status.required' => 'Status buku wajib dipilih.',
            'status.in' => 'Status buku harus Tersedia atau Dipinjam.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
        ]);

        $validated['tahun'] = (int) substr($validated['tgl_terbit'], 0, 4);

        return $validated;
    }
}
