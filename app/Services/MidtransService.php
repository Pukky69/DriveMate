<?php

namespace App\Services;

use Midtrans\Snap;
use Midtrans\Config;

class MidtransService
{
    public function __construct()
    {
        // Set konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$clientKey = env('MIDTRANS_CLIENT_KEY');
        Config::$isProduction = false; // Set ke true jika menggunakan production
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    // Fungsi untuk membuat transaksi di Midtrans
    public function createTransaction($params)
    {
        try {
            return Snap::createTransaction($params);
        } catch (\Exception $e) {
            throw new \Exception("Error API Midtrans: " . $e->getMessage());
        }
    }
}
