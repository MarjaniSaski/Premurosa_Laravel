<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewProduct extends Model
{
    use HasFactory;

    protected $table = 'new_products';

    protected $fillable = [
        'kode_produk',
        'nama',
        'kategori',
        'deskripsi',
        'harga',
        'stok',
        'gambar'
    ];
    
    protected $appends = ['gambar_url'];

    public function getGambarUrlAttribute()
    {
        return $this->gambar ? 
        asset('storage/' . $this->gambar)
        : null;
    }
}
