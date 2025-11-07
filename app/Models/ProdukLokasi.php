<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProdukLokasi extends Model
{
    use HasFactory;

    protected $table = 'produk_lokasi';

    protected $fillable = [
        'produk_id',
        'lokasi_id',
        'stok',
    ];

    protected $casts = [
        'stok' => 'integer',
    ];

    // Relationships
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function mutasi()
    {
        return $this->hasMany(Mutasi::class);
    }

    // Stok yang tersedia (tidak di-reserved)
    public function getStokTersediaAttribute()
    {
        return $this->stok;
    }
}
