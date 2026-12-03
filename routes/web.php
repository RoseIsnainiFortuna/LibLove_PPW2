<?php

use App\Http\Controllers\GoogleController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Home');
})->name('home');

Route::get('/home', function () {
    return redirect()->route('home');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/profile', function () {
    $borrowings = request()->user()
        ->borrowings()
        ->with('book')
        ->whereNull('returned_at')
        ->latest('borrowed_at')
        ->get();

    return view('profile', compact('borrowings'));
})->middleware('auth')->name('profile');

Route::get('/dashboard', function () {
    return redirect()->route('profile');
})
    ->middleware('auth')
    ->name('dashboard');

Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])
    ->middleware('auth')
    ->name('notifikasi.baca');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'create'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'store'])->middleware('throttle:login');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', function () {
            $totalBuku = Book::count();
            $bukuTersedia = Book::where('status', 'Tersedia')->count();
            $bukuDipinjam = Book::where('status', 'Dipinjam')->count();
            $totalKategori = Book::query()->distinct()->count('kategori');
            $bukuTerbaru = Book::query()->latest()->limit(5)->get();

            return view('admin.dashboard', compact(
                'totalBuku',
                'bukuTersedia',
                'bukuDipinjam',
                'totalKategori',
                'bukuTerbaru'
            ));
        })->name('dashboard');
    });
});

Route::get('/katalog', [BookController::class, 'index'])->name('buku.index');

Route::post('/buku/{book}/pinjam', [BorrowingController::class, 'store'])
    ->middleware('auth')
    ->name('buku.pinjam');

Route::post('/peminjaman/{borrowing}/kembalikan', [BorrowingController::class, 'return'])
    ->middleware('auth')
    ->name('peminjaman.kembalikan');

Route::get('/buku/search', [BookController::class, 'search'])->name('buku.search');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/buku/create', [BookController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BookController::class, 'store'])->name('buku.store');
    Route::get('/buku/{book}/edit', [BookController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{book}', [BookController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [BookController::class, 'destroy'])->name('buku.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])
        ->name('google.redirect');

    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
        ->name('google.callback');
});