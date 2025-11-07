<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lokasi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lokasi';

    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'tipe_lokasi',
        'alamat',
        'kota',
        'provinsi',
        'kode_pos',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Many-to-Many dengan Produk
    public function produk()
    {
        return $this->belongsToMany(Produk::class, 'produk_lokasi')
                    ->withPivot('stok')
                    ->withTimestamps();
    }

    // Akses pivot table
    public function produkLokasi()
    {
        return $this->hasMany(ProdukLokasi::class);
    }
}
