<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function token(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'product_name' => 'required|string',
            'price' => 'required|numeric|min:1',
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . uniqid(),
                'gross_amount' => (int) $request->price,
            ],
            'item_details' => [[
                'id' => 'ITEM-1',
                'price' => (int) $request->price,
                'quantity' => 1,
                'name' => $request->product_name,
            ]],
            'customer_details' => [
                'first_name' => $request->name,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return response()->json([
                'token' => $snapToken
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
