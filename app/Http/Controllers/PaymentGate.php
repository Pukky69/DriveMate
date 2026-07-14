<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Booking;

class PaymentGate extends Controller
{
    protected $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255', 
            'start_date' => 'required|date|after_or_equal:today', 
            'end_date' => 'required|date|after_or_equal:start_date', 
            'car_id' => 'required|exists:cars,id',
            'total_price' => 'required|numeric',
        ]);

        $orderId = uniqid('order-');
        $car = Car::findOrFail($request->car_id);
        $totalPrice = $request->total_price;

        // Simpan booking dengan status "Pending"
        $booking = Booking::create([
            'car_id' => $request->car_id,
            'nama_lengkap' => $request->name,        
            'alamat_lengkap' => $request->address,   
            'nomer_wa' => $request->phone,            
            'email' => $request->email,
            'payment_method' => 'Midtrans',
            'booking_code' => $orderId,
            'payment_status' => 'Pending',
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => $totalPrice,
            
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ],
        ];

        try {
            $transaction = $this->midtrans->createTransaction($params);

            if (isset($transaction->token)) {
                return response()->json(['snapToken' => $transaction->token]);
            }

            return response()->json(['error' => 'Gagal mendapatkan token pembayaran.'], 500);
        } catch (\Exception $e) {
            $booking->update(['payment_status' => 'Failed']);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}