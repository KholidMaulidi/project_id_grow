<?php

namespace App\Http\Controllers\Api\Mutasi;

use App\Http\Controllers\Controller;
use App\Models\Mutasi;
use App\Models\ProdukLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MutasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Mutasi::with(['produkLokasi.produk', 'produkLokasi.lokasi', 'user']);

        // Filter by jenis mutasi
        if ($request->has('jenis_mutasi')) {
            $query->where('jenis_mutasi', $request->jenis_mutasi);
        }

        // Filter by date range
        if ($request->has('tanggal_dari')) {
            $query->where('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->has('tanggal_sampai')) {
            $query->where('tanggal', '<=', $request->tanggal_sampai);
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $mutasi = $query->orderBy('tanggal', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate($request->get('per_page', 15));

        return response()->json($mutasi);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis_mutasi' => 'required|in:masuk,keluar',
            'produk_id' => 'required|exists:produk,id',
            'lokasi_id' => 'required|exists:lokasi,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Get or create ProdukLokasi
            $produkLokasi = ProdukLokasi::firstOrCreate(
                [
                    'produk_id' => $validated['produk_id'],
                    'lokasi_id' => $validated['lokasi_id']
                ],
                ['stok' => 0, 'stok_reserved' => 0]
            );

            // Generate nomor mutasi
            $prefix = strtoupper(substr($validated['jenis_mutasi'], 0, 1)); // M untuk masuk, K untuk keluar
            $date = date('Ymd');
            $lastMutasi = Mutasi::where('nomor_mutasi', 'like', "{$prefix}{$date}%")
                            ->orderBy('nomor_mutasi', 'desc')
                            ->first();
            
            if ($lastMutasi) {
                $lastNumber = intval(substr($lastMutasi->nomor_mutasi, -4));
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }
            
            $nomorMutasi = $prefix . $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

            // Update stok based on jenis mutasi
            if ($validated['jenis_mutasi'] === 'masuk') {
                $produkLokasi->stok += $validated['jumlah'];
            } elseif ($validated['jenis_mutasi'] === 'keluar') {
                // Validasi stok mencukupi
                if ($produkLokasi->stok < $validated['jumlah']) {
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Stok tidak mencukupi',
                        'stok_tersedia' => $produkLokasi->stok,
                        'jumlah_diminta' => $validated['jumlah']
                    ], 400);
                }
                $produkLokasi->stok -= $validated['jumlah'];
            }

            $produkLokasi->save();

            // Create mutasi record
            $mutasi = Mutasi::create([
                'nomor_mutasi' => $nomorMutasi,
                'tanggal' => $validated['tanggal'],
                'jenis_mutasi' => $validated['jenis_mutasi'],
                'produk_lokasi_id' => $produkLokasi->id,
                'user_id' => $request->user()->id,
                'jumlah' => $validated['jumlah'],
                'keterangan' => $validated['keterangan'] ?? null
            ]);

            DB::commit();

            $mutasi->load(['produkLokasi.produk', 'produkLokasi.lokasi', 'user']);

            return response()->json([
                'message' => 'Mutasi created successfully',
                'data' => $mutasi,
                'stok_akhir' => $produkLokasi->stok
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create mutasi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Mutasi $mutasi)
    {
        $mutasi->load(['produkLokasi.produk', 'produkLokasi.lokasi', 'user']);

        return response()->json([
            'data' => $mutasi
        ]);
    }

    public function update(Request $request, Mutasi $mutasi)
    {
        $validated = $request->validate([
            'tanggal' => 'sometimes|date',
            'keterangan' => 'nullable|string',
        ]);
        
        // Only allow updating non-critical fields (tidak mengubah jumlah dan jenis mutasi)
        $mutasi->update($validated);

        $mutasi->load(['produkLokasi.produk', 'produkLokasi.lokasi', 'user']);

        return response()->json([
            'message' => 'Mutasi updated successfully',
            'data' => $mutasi
        ]);
    }

    public function destroy(Mutasi $mutasi)
    {
        try {
            DB::beginTransaction();

            // Reverse the stock mutation
            $produkLokasi = $mutasi->produkLokasi;

            if ($mutasi->jenis_mutasi === 'masuk') {
                // Validasi stok tidak akan menjadi negatif setelah di-reverse
                if ($produkLokasi->stok < $mutasi->jumlah) {
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Tidak dapat menghapus mutasi: stok akan menjadi negatif',
                        'stok_saat_ini' => $produkLokasi->stok,
                        'jumlah_mutasi' => $mutasi->jumlah
                    ], 400);
                }
                $produkLokasi->stok -= $mutasi->jumlah;
            } elseif ($mutasi->jenis_mutasi === 'keluar') {
                $produkLokasi->stok += $mutasi->jumlah;
            }

            $produkLokasi->save();
            $mutasi->delete();

            DB::commit();

            return response()->json([
                'message' => 'Mutasi deleted successfully',
                'stok_akhir' => $produkLokasi->stok
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to delete mutasi',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}