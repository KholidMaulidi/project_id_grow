<?php

namespace App\Http\Controllers\Api\Produk;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with(['lokasi', 'produkLokasi.lokasi']);

        // Filter by kategori
        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                ->orWhere('kode_produk', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $produk = $query->paginate($request->get('per_page', 15));

        // Add total stok untuk setiap produk
        $produk->getCollection()->transform(function ($item) {
            $item->total_stok = $item->total_stok;
            return $item;
        });

        return response()->json($produk);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_produk' => 'required|string|max:50|unique:produk',
            'nama_produk' => 'required|string|max:200',
            'kategori' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $produk = Produk::create($validated);

        return response()->json([
            'message' => 'Produk created successfully',
            'data' => $produk
        ], 201);
    }

    public function show(Produk $produk)
    {
        $produk->load(['lokasi', 'produkLokasi.lokasi']);
        $produk->total_stok = $produk->total_stok;

        return response()->json([
            'data' => $produk
        ]);
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'kode_produk' => 'sometimes|string|max:50|unique:produk,kode_produk,' . $produk->id,
            'nama_produk' => 'sometimes|string|max:200',
            'kategori' => 'sometimes|string|max:100',
            'satuan' => 'sometimes|string|max:50',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $produk->update($validated);

        return response()->json([
            'message' => 'Produk updated successfully',
            'data' => $produk
        ]);
    }

    public function destroy(Produk $produk)
    {
        // Soft delete
        $produk->delete();

        return response()->json([
            'message' => 'Produk deleted successfully'
        ]);
    }

    // Get mutasi history for specific produk
    public function mutasiHistory(Produk $produk)
    {
        $mutasi = $produk->produkLokasi()
            ->with(['mutasi' => function($query) {
                $query->with(['user', 'produkLokasi.lokasi'])
                    ->orderBy('tanggal', 'desc')
                    ->orderBy('created_at', 'desc');
            }])
            ->get()
            ->flatMap(function($produkLokasi) {
                return $produkLokasi->mutasi->map(function($m) use ($produkLokasi) {
                    return [
                        'id' => $m->id,
                        'nomor_mutasi' => $m->nomor_mutasi,
                        'tanggal' => $m->tanggal,
                        'jenis_mutasi' => $m->jenis_mutasi,
                        'jumlah' => $m->jumlah,
                        'keterangan' => $m->keterangan,
                        'lokasi' => $m->produkLokasi->lokasi->nama_lokasi ?? null,
                        'user' => $m->user->name ?? null,
                        'created_at' => $m->created_at,
                    ];
                });
            });

        return response()->json([
            'produk' => [
                'id' => $produk->id,
                'kode_produk' => $produk->kode_produk,
                'nama_produk' => $produk->nama_produk,
            ],
            'mutasi' => $mutasi
        ]);
    }

}