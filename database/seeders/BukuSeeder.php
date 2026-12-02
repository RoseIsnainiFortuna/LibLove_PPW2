<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         for ($i = 0; $i < 20; $i++) {
            Book::create([
                'judul' => fake()->sentence(3),
                'penulis' => fake()->name(),
                'kategori' => fake()->word(),
                'tahun' => fake()->numberBetween(2000, 2026),
                'harga' => fake()->numberBetween(20000, 150000),
                'status' => 'Tersedia',
                'deskripsi' => fake()->sentence(),
            ]);
         }
    }
}
