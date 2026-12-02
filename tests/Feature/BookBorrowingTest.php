<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BookBorrowingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->string('role')->default('user');
            $table->timestamps();
        });

        Schema::create('books', function ($table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->string('kategori');
            $table->unsignedSmallInteger('tahun')->nullable();
            $table->date('tgl_terbit')->nullable();
            $table->decimal('harga', 10, 2)->default(0);
            $table->string('status');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('borrowings', function ($table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('borrowed_at');
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_member_can_borrow_an_available_book(): void
    {
        $member = User::create([
            'name' => 'Anggota',
            'email' => 'member@example.test',
            'role' => 'user',
        ]);
        $book = $this->createBook('Tersedia');

        $this->actingAs($member)
            ->post(route('buku.pinjam', $book))
            ->assertRedirect(route('buku.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'status' => 'Dipinjam',
        ]);
        $this->assertDatabaseHas('borrowings', [
            'book_id' => $book->id,
            'user_id' => $member->id,
            'returned_at' => null,
        ]);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSeeText('Peminjaman saya')
            ->assertSeeText('Buku Uji');
    }

    public function test_unavailable_book_cannot_be_borrowed(): void
    {
        $member = User::create([
            'name' => 'Anggota',
            'email' => 'member@example.test',
            'role' => 'user',
        ]);
        $book = $this->createBook('Dipinjam');

        $this->actingAs($member)
            ->post(route('buku.pinjam', $book))
            ->assertRedirect(route('buku.index'))
            ->assertSessionHas('error');

        $this->assertSame(0, Borrowing::count());
    }

    public function test_only_members_can_borrow_books(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'role' => 'admin',
        ]);
        $book = $this->createBook('Tersedia');

        $this->actingAs($admin)
            ->post(route('buku.pinjam', $book))
            ->assertForbidden();

        $this->assertSame('Tersedia', $book->fresh()->status);
        $this->assertSame(0, Borrowing::count());
    }

    public function test_guest_must_sign_in_before_borrowing(): void
    {
        $book = $this->createBook('Tersedia');

        $this->post(route('buku.pinjam', $book))
            ->assertRedirect('/login');

        $this->assertSame('Tersedia', $book->fresh()->status);
        $this->assertSame(0, Borrowing::count());
    }

    private function createBook(string $status): Book
    {
        return Book::create([
            'judul' => 'Buku Uji',
            'penulis' => 'Penulis',
            'kategori' => 'Novel',
            'tahun' => 2026,
            'harga' => 50000,
            'status' => $status,
        ]);
    }
}
