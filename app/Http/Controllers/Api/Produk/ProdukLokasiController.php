<?php

namespace App\Http\Controllers\Api\Produk;

use App\Http\Controllers\Controller;
use App\Models\ProdukLokasi;
use Illuminate\Http\Request;

class ProdukLokasiController extends Controller
{
    /**
     * Menampilkan daftar produk lokasi (dengan relasi produk dan lokasi)
     */
    public function index(Request $request)
    {
        $query = ProdukLokasi::with(['produk', 'lokasi']);

        // Filter berdasarkan produk_id
        if ($request->has('produk_id')) {
            $query->where('produk_id', $request->produk_id);
        }

        // Filter berdasarkan lokasi_id
        if ($request->has('lokasi_id')) {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        // Pencarian produk berdasarkan nama/kode produk
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('produk', function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                ->orWhere('kode_produk', 'like', "%{$search}%");
            });
        }

        // Pagination
        $produkLokasi = $query->paginate($request->get('per_page', 15));

        return response()->json($produkLokasi);
    }

    /**
     * Menyimpan data produk lokasi baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'lokasi_id' => 'required|exists:lokasi,id',
            'stok' => 'required|integer|min:0',
        ]);

        // Cegah duplikasi data produk di lokasi yang sama
        $exists = ProdukLokasi::where('produk_id', $validated['produk_id'])
            ->where('lokasi_id', $validated['lokasi_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Produk ini sudah terdaftar di lokasi tersebut'
            ], 422);
        }

        $produkLokasi = ProdukLokasi::create($validated);

        return response()->json([
            'message' => 'Produk lokasi berhasil ditambahkan',
            'data' => $produkLokasi->load(['produk', 'lokasi']),
        ], 201);
    }

    /**
     * Menampilkan detail satu produk lokasi
     */
    public function show(ProdukLokasi $produkLokasi)
    {
        $produkLokasi->load(['produk', 'lokasi']);

        return response()->json([
            'data' => $produkLokasi
        ]);
    }

    /**
     * Mengupdate data produk lokasi (misalnya stok)
     */
    public function update(Request $request, ProdukLokasi $produkLokasi)
    {
        $validated = $request->validate([
            'stok' => 'sometimes|integer|min:0',
        ]);

        $produkLokasi->update($validated);

        return response()->json([
            'message' => 'Data produk lokasi berhasil diperbarui',
            'data' => $produkLokasi
        ]);
    }

    /**
     * Menghapus data produk lokasi
     */
    public function destroy(ProdukLokasi $produkLokasi)
    {
        $produkLokasi->delete();

        return response()->json([
            'message' => 'Data produk lokasi berhasil dihapus'
        ]);
    }
}
