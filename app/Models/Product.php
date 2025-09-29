<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'kd_produk',
        'nama',
        'poin',
        'detail',
        'foto',
        'status', 
    ];
}
