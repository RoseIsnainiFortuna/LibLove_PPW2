<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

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

    public function return(Request $request, int $borrowing): RedirectResponse
    {
        abort_unless($request->user()->role === 'user', 403);

        $activeBorrowing = $request->user()
            ->borrowings()
            ->whereKey($borrowing)
            ->whereNull('returned_at')
            ->firstOrFail();

        $returned = DB::transaction(function () use ($request, $activeBorrowing): bool {
            $book = Book::query()
                ->whereKey($activeBorrowing->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $borrowing = $request->user()
                ->borrowings()
                ->whereKey($activeBorrowing->id)
                ->whereNull('returned_at')
                ->lockForUpdate()
                ->first();

            if (! $borrowing) {
                return false;
            }

            $now = Carbon::now();
            $borrowing->update(['returned_at' => $now]);
            $book->update(['status' => 'Tersedia']);

            return true;
        });

        if (! $returned) {
            return redirect()
                ->route('profile')
                ->with('error', 'Buku ini sudah dikembalikan.');
        }

        return redirect()
            ->route('profile')
            ->with('success', 'Buku "' . $activeBorrowing->book->judul . '" berhasil dikembalikan.');
    }
}
