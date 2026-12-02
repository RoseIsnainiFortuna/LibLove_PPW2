<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function store(Request $request, Book $book): RedirectResponse
    {
        abort_unless($request->user()->role === 'user', 403);

        $borrowed = DB::transaction(function () use ($request, $book): bool {
            $updated = Book::query()
                ->whereKey($book->id)
                ->where('status', 'Tersedia')
                ->update([
                    'status' => 'Dipinjam',
                    'updated_at' => now(),
                ]);

            if ($updated !== 1) {
                return false;
            }

            Borrowing::create([
                'book_id' => $book->id,
                'user_id' => $request->user()->id,
                'borrowed_at' => now(),
            ]);

            return true;
        });

        if (! $borrowed) {
            return redirect()
                ->route('buku.index')
                ->with('error', 'Buku tersebut sudah tidak tersedia untuk dipinjam.');
        }

        return redirect()
            ->route('buku.index')
            ->with('success', 'Buku "' . $book->judul . '" berhasil dipinjam.');
    }
}
