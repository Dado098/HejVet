<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
   // PembayaranController.php


   public function store(Request $request)
   {
        // Validasi input yang diterima dari frontend
    $validated = $request->validate([
        'order_id' => 'required|unique:pembayarans,order_id',
        'user_id' => 'required|exists:users,id',
        'hewan_id' => 'required|exists:hewans,id',
        'metode_pembayaran' => 'required|string',
        'kode_pembayaran' => 'nullable|string',
        'total_tagihan' => 'required|numeric',
        'batas_pembayaran' => 'nullable|date',
    ]);

    try {
        // Konversi `batas_pembayaran` ke format yang benar
        $batasPembayaran = $validated['batas_pembayaran']
            ? Carbon::parse($validated['batas_pembayaran'])->format('Y-m-d H:i:s')
            : null;

        // Simpan data pembayaran
        $pembayaran = Pembayaran::create([
            'order_id' => $validated['order_id'],
            'user_id' => $validated['user_id'],
            'hewan_id' => $validated['hewan_id'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'kode_pembayaran' => $validated['kode_pembayaran'] ?? null,
            'total_tagihan' => $validated['total_tagihan'],
            'batas_pembayaran' => $batasPembayaran,
        ]);

        return response()->json([
            'message' => 'Pembayaran berhasil dibuat',
            'data' => $pembayaran,
        ], 201);
    } catch (\Exception $e) {
        Log::error('Gagal membuat pembayaran:', [
            'error' => $e->getMessage(),
            'input' => $request->all(),
        ]);
        return response()->json([
            'message' => 'Gagal membuat pembayaran',
            'error' => $e->getMessage(),
        ], 500);
    }
}


    // Get All (Index)
    public function index()
    {
        try {
            // Mengambil semua data pembayaran beserta relasinya
            $pembayarans = Pembayaran::with(['user', 'hewan'])->get();

            // Mengembalikan response JSON
            return response()->json([
                'message' => 'Daftar semua pembayaran',
                'data' => $pembayarans,
            ], 200);
        } catch (\Exception $e) {
            // Menangani error
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengambil data pembayaran',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Show By Id
    public function show($id)
    {
        $pembayaran = Pembayaran::with(['user', 'hewan'])->findOrFail($id);

        return response()->json($pembayaran);
    }

    // Konfirmasi Pembayaran
    public function konfirmasi(Request $request, $id)
    {
        // Cari pembayaran berdasarkan ID
        $pembayaran = Pembayaran::findOrFail($id);

        // Validasi input kode_pembayaran
        $request->validate([
            'kode_pembayaran' => 'required|numeric|digits:10', // Kode harus angka dan 10 digit
        ]);

        // Cek apakah kode_pembayaran sesuai dengan database
        if ($request->kode_pembayaran !== $pembayaran->kode_pembayaran) {
            return response()->json([
                'message' => 'Kode pembayaran tidak valid.',
            ], 400); // Status 400 untuk kesalahan input
        }

        // Validasi jika statusnya sudah dibayar
        if ($pembayaran->status === 'sukses sudah melakukan pembayaran') {
            return response()->json([
                'message' => 'Pembayaran sudah dikonfirmasi sebelumnya.',
                'data' => $pembayaran,
            ], 200);
        }

        // Update status pembayaran menjadi sukses
        $pembayaran->update([
            'status' => 'sukses sudah melakukan pembayaran',
            'batas_pembayaran' => null, // Reset batas waktu jika pembayaran selesai
            'updated_at' => now(),
        ]);

        // Response sukses
        return response()->json([
            'message' => 'Pembayaran berhasil dikonfirmasi.',
            'data' => $pembayaran,
        ], 200);
    }

    // PembayaranController.php

public function destroy($id)
{
    try {
        // Cari pembayaran berdasarkan ID
        $pembayaran = Pembayaran::findOrFail($id);

        // Menghapus pembayaran
        $pembayaran->delete();

        // Mengembalikan response sukses
        return response()->json([
            'message' => 'Pembayaran berhasil dihapus',
        ], 200);
    } catch (\Exception $e) {
        // Jika terjadi kesalahan saat menghapus
        return response()->json([
            'message' => 'Terjadi kesalahan saat menghapus pembayaran',
            'error' => $e->getMessage(),
        ], 500);
    }
}

}
