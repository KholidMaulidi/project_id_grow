<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    use  HasFactory, SoftDeletes;

    protected $table = 'produk';

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'kategori',
        'satuan',
        'deskripsi',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Many-to-Many dengan Lokasi
    public function lokasi()
    {
        return $this->belongsToMany(Lokasi::class, 'produk_lokasi')
                    ->withPivot('stok')
                    ->withTimestamps();
    }

    // Akses pivot table
    public function produkLokasi()
    {
        return $this->hasMany(ProdukLokasi::class);
    }

    // Total stok di semua lokasi
    public function getTotalStokAttribute()
    {
        return $this->produkLokasi()->sum('stok');
    }
}
