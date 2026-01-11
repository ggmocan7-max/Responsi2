<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Set konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        
        Config::$isProduction = config('services.midtrans.is_production', false);
        
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function getSnapToken(Request $request)
    {
        // Contoh data transaksi.
        // Di aplikasi nyata, ambil 'gross_amount' dari total keranjang belanja user.
        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . time() . '-' . rand(100, 999),
                'gross_amount' => (int) $request->input('amount', 10000), // Default 10.000 jika tidak ada input
            ],
            'customer_details' => [
                'first_name' => 'Pelanggan',
                'email' => 'customer@example.com',
            ],
        ];

        try {
            // Ambil Snap Token dari Midtrans
            $snapToken = Snap::getSnapToken($params);
            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}