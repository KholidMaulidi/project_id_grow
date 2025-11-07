<?php

namespace App\Http\Controllers\Api\Lokasi;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Lokasi::with(['produk']);

        // Filter by tipe
        if ($request->has('tipe_lokasi')) {
            $query->where('tipe_lokasi', $request->tipe_lokasi);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lokasi', 'like', "%{$search}%")
                ->orWhere('kode_lokasi', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $lokasi = $query->paginate($request->get('per_page', 15));

        return response()->json($lokasi);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_lokasi' => 'required|string|max:50|unique:lokasi',
            'nama_lokasi' => 'required|string|max:200',
            'tipe_lokasi' => 'required|string|max:50',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'is_active' => 'boolean'
        ]);

        $lokasi = Lokasi::create($validated);

        return response()->json([
            'message' => 'Lokasi created successfully',
            'data' => $lokasi
        ], 201);
    }

    public function show(Lokasi $lokasi)
    {
        $lokasi->load(['produk', 'produkLokasi.produk']);

        return response()->json([
            'data' => $lokasi
        ]);
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $validated = $request->validate([
            'kode_lokasi' => 'sometimes|string|max:50|unique:lokasi,kode_lokasi,' . $lokasi->id,
            'nama_lokasi' => 'sometimes|string|max:200',
            'tipe_lokasi' => 'sometimes|string|max:50',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'is_active' => 'boolean'
        ]);

        $lokasi->update($validated);

        return response()->json([
            'message' => 'Lokasi updated successfully',
            'data' => $lokasi
        ]);
    }

    public function destroy(Lokasi $lokasi)
    {
        // Soft delete
        $lokasi->delete();

        return response()->json([
            'message' => 'Lokasi deleted successfully'
        ]);
    }
}