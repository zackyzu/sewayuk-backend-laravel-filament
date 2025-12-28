<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Import Str untuk bikin kode acak

class TransactionController extends Controller
{
    // ... method index() yang sudah ada ...
    public function index(Request $request)
    {
        // Ambil transaksi milik User yang sedang login (jika pakai token)
        // Atau ambil berdasarkan parameter user_id (cara sederhana)
        
        $userId = $request->query('user_id'); // ?user_id=1

        if (!$userId) {
            return response()->json(['status' => 'error', 'message' => 'User ID required'], 400);
        }

        $transactions = Transaction::with(['vehicle', 'user'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc') // Urutkan dari yang terbaru
            ->get();

        // Format data agar mudah dibaca Flutter
        $data = $transactions->map(function ($trx) {
            return [
                'id' => $trx->id,
                'booking_code' => $trx->booking_code,
                'start_date' => $trx->start_date->format('Y-m-d'), // Format tanggal
                'end_date' => $trx->end_date->format('Y-m-d'),
                'total_price' => $trx->total_price,
                'status' => $trx->status,
                'payment_method' => $trx->payment_method,
                
                // Data User
                'user' => [
                    'name' => $trx->user->name,
                ],

                // Data Kendaraan
                'vehicle' => [
                    'name' => $trx->vehicle->name,
                    'image_url' => asset('storage/' . $trx->vehicle->image),
                ]
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Method baru untuk menyimpan data (Create)
    public function store(Request $request)
    {
        // 1. Validasi Input dari Flutter
        $validator = validator($request->all(), [
            'vehicle_id' => 'required|exists:vehicles,id',
            'user_id'    => 'required|exists:users,id', // Pastikan user ID 1 ada di DB
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'total_price'=> 'required|numeric',
            'payment_method' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Buat Kode Booking Unik (Contoh: TRX-A1B2C)
        $bookingCode = 'TRX-' . strtoupper(Str::random(5));

        // 3. Simpan ke Database
        try {
            $transaction = Transaction::create([
                'booking_code' => $bookingCode,
                'vehicle_id'   => $request->vehicle_id,
                'user_id'      => $request->user_id,
                'start_date'   => $request->start_date,
                'end_date'     => $request->end_date,
                'total_price'  => $request->total_price,
                'status'       => 'pending', // Status awal: Menunggu Bayar
                'payment_method' => $request->payment_method,
            ]);

            // 4. Kirim Respon Sukses ke Flutter
            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil dibuat',
                'data' => $transaction
            ], 201); // 201 = Created

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}