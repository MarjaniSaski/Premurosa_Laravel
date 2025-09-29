<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'foto',
        'jenis_barang',
        'jenis_bahan',
        'details',
        'nama_lengkap',
        'alamat_lengkap',
        'tanggal_penjemputan',
        'berat_kg',
        'status',
    ];

    // Casting foto sebagai array agar otomatis decode JSON
    protected $casts = [
        'foto' => 'array',
        'tanggal_penjemputan' => 'date',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk mendapatkan URL lengkap foto
    public function getFotoUrlsAttribute()
    {
        if (!$this->foto) {
            return [];
        }

        return collect($this->foto)->map(function ($foto) {
            return url($foto); // Membuat URL lengkap, misal http://localhost/storage/orders/xxx.jpg
        })->toArray();
    }
}
