<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookCrudValidationTest extends TestCase
{
    public function test_create_displays_indonesian_validation_errors(): void
    {
        $response = $this->from('/buku/create')->post(route('buku.store'), []);

        $response->assertRedirect('/buku/create')
            ->assertSessionHasErrors([
                'judul',
                'penulis',
                'kategori',
                'tgl_terbit',
                'harga',
                'status',
            ]);

        $this->get('/buku/create')
            ->assertSeeText('Judul buku wajib diisi.')
            ->assertSeeText('Nama penulis wajib diisi.')
            ->assertSeeText('Tanggal terbit wajib diisi.');
    }

    public function test_publication_date_is_cast_to_carbon_using_dates_property(): void
    {
        $book = new Book();
        $book->setRawAttributes(['tgl_terbit' => '2026-10-22']);

        $this->assertInstanceOf(Carbon::class, $book->tgl_terbit);
        $this->assertSame('22/10/2026', $book->tgl_terbit->format('d/m/Y'));
    }
}
