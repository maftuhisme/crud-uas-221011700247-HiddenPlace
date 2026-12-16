<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    protected $fillable = [
        'gambar',
        'nama_wisata',
        'lokasi',
        'harga_tiket',
        'jam_operasional',
        'kategori',
        'deskripsi',
    ];
}
