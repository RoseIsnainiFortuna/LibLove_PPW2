<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $dates = [
        'tgl_terbit',
    ];

    public function getDates(): array
    {
        return array_merge(parent::getDates(), $this->dates);
    }

    protected $fillable = [
        'judul',
        'penulis',
        'kategori',
        'tahun',
        'tgl_terbit',
        'harga',
        'status',
        'deskripsi',
        'gambar',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowing(): HasMany
    {
        return $this->borrowings()->whereNull('returned_at');
    }
}
