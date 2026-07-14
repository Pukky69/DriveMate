<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log;

class MidtransCallbackController extends Controller
{
    public function receiveNotification(Request $request)
    {
        Log::debug('Midtrans Callback: Initiating receiveNotification method.', ['request_all' => $request->all()]);

        // Set konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        Log::debug('Midtrans Callback: Midtrans Config set. Server Key first 5: ' . substr(Config::$serverKey, 0, 5));

        try {
            $notification = new Notification();
            Log::debug('Midtrans Callback: Notification object successfully created.');
        } catch (\Exception $e) {
            Log::error('Midtrans Callback: Failed to create Notification object or verification failed. Error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to parse notification or verification failed'], 400);
        }

        $transactionStatus = $notification->transaction_status;
        $orderId = $notification->order_id;
        $grossAmount = $notification->gross_amount;
        $fraudStatus = $notification->fraud_status;

        Log::debug('Midtrans Callback: Parsed Notification Data.', [
            'order_id' => $orderId,
            'transaction_status' => $transactionStatus,
            'gross_amount' => $grossAmount,
            'fraud_status' => $fraudStatus
        ]);

        // Cari booking berdasarkan booking_code (order_id dari Midtrans)
        $booking = Booking::where('booking_code', $orderId)->first();

        if (!$booking) {
            Log::warning("Midtrans Callback: Booking with code [{$orderId}] not found in database.");
            return response()->json(['message' => 'Booking not found'], 404);
        }

        Log::debug("Midtrans Callback: Booking found. Current status: {$booking->payment_status}. New status from Midtrans: {$transactionStatus}.");

        // Logika update status booking
        try {
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    $booking->update(['payment_status' => 'Challenge']);
                } else if ($fraudStatus == 'accept') {
                    $booking->update(['payment_status' => 'Success']);
                }
            } else if ($transactionStatus == 'settlement') {
                $booking->update(['payment_status' => 'Success']);
            } else if ($transactionStatus == 'pending') {
                $booking->update(['payment_status' => 'Pending']);
            } else if ($transactionStatus == 'deny') {
                $booking->update(['payment_status' => 'Denied']);
            } else if ($transactionStatus == 'expire') {
                $booking->update(['payment_status' => 'Expired']);
            } else if ($transactionStatus == 'cancel') {
                $booking->update(['payment_status' => 'Cancelled']);
            } else if ($transactionStatus == 'refund') {
                $booking->update(['payment_status' => 'Refunded']);
            } else if ($transactionStatus == 'partial_refund') {
                $booking->update(['payment_status' => 'Partial Refund']);
            } else if ($transactionStatus == 'authorize') {
                $booking->update(['payment_status' => 'Authorized']);
            } else {
                 Log::warning("Midtrans Callback: Unhandled transaction status: {$transactionStatus} for order [{$orderId}].");
                 return response()->json(['message' => 'Unhandled status'], 200); 
            }

            Log::info("Midtrans Callback: Order [{$orderId}] status updated to: {$booking->payment_status} in database.");
            return response()->json(['message' => 'Notification received and status updated'], 200);

        } catch (\Exception $e) {
            Log::error("Midtrans Callback: Error updating booking status for order [{$orderId}]. Error: " . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error during status update'], 500);
        }
    }
}