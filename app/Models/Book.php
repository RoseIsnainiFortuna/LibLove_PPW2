<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
