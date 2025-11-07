<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    use HasFactory;

    protected $table = 'mutasi';

    protected $fillable = [
        'nomor_mutasi',
        'tanggal',
        'jenis_mutasi',
        'produk_lokasi_id',
        'user_id',
        'jumlah',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
    ];

    // Relationships
    public function produkLokasi()
    {
        return $this->belongsTo(ProdukLokasi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk mendapatkan info produk dan lokasi
    public function getProdukAttribute()
    {
        return $this->produkLokasi->produk;
    }

    public function getLokasiAttribute()
    {
        return $this->produkLokasi->lokasi;
    }
}