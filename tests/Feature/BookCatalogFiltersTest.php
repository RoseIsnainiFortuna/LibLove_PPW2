<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BookCatalogFiltersTest extends TestCase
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

        Schema::create('books', function ($table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->string('kategori');
            $table->date('tgl_terbit')->nullable();
            $table->decimal('harga', 10, 2)->default(0);
            $table->string('status');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function test_catalog_filters_by_title_or_author_category_and_availability(): void
    {
        Book::create([
            'judul' => 'Laut Bercerita',
            'penulis' => 'Leila S. Chudori',
            'kategori' => 'Novel',
            'status' => 'Tersedia',
        ]);
        Book::create([
            'judul' => 'Pulang',
            'penulis' => 'Leila S. Chudori',
            'kategori' => 'Novel',
            'status' => 'Dipinjam',
        ]);
        Book::create([
            'judul' => 'Belajar Sains',
            'penulis' => 'Penulis Lain',
            'kategori' => 'Pendidikan',
            'status' => 'Tersedia',
        ]);

        $this->get('/katalog?search=Leila&kategori=Novel&status=Tersedia')
            ->assertOk()
            ->assertSeeText('Laut Bercerita')
            ->assertDontSeeText('Pulang')
            ->assertDontSeeText('Belajar Sains');
    }
}
