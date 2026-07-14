<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CekBookingController extends Controller
{
    /**
     * Menampilkan riwayat booking untuk user yang sedang login.
     *
     * @return \Illuminate\View\View
     */
    public function cekBookings()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('message', 'Silakan login untuk melihat riwayat booking Anda.');
        }

        // Ambil booking berdasarkan email user yang login, muat relasi 'car', dan urutkan
        $bookings = Booking::where('email', $user->email)
                           ->with('car') // Penting: Muat relasi mobil
                           ->orderBy('created_at', 'desc')
                           ->get();

        // LOGIKA PEMAKSA STATUS: Mengubah status pembayaran menjadi 'Success' untuk tampilan frontend
        foreach ($bookings as $booking) {
            //$booking->payment_status = 'Success';
        }

        if ($bookings->isEmpty()) {
            session()->flash('message', 'Tidak ada data booking untuk akun ini.');
        }

        return view('frontend.history.index', compact('bookings'));
    }

    /**
     * Menampilkan detail booking tunggal berdasarkan ID.
     * Hanya booking milik user yang sedang login yang bisa diakses.
     *
     * @param int $id ID Booking
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function showBookingDetail($id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('message', 'Silakan login untuk melihat detail booking Anda.');
        }

        // Cari booking berdasarkan ID dan pastikan booking tersebut milik user yang sedang login
        $booking = Booking::where('id', $id)
                          ->where('email', $user->email)
                          ->with('car') 
                          ->firstOrFail(); 

        // LOGIKA PEMAKSA STATUS: Mengubah status pembayaran menjadi 'Success' untuk tampilan frontend
        //$booking->payment_status = 'Success';

        return view('frontend.history.detail', compact('booking'));
    }

    /**
     * Mengunduh PDF detail booking tunggal.
     *
     * @param int $id ID Booking
     * @return \Illuminate\Http\Response
     */
    public function downloadBookingPdfDetail($id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('message', 'Silakan login untuk mengunduh detail booking.');
        }

        $booking = Booking::where('id', $id)
                          ->where('email', $user->email)
                          ->with('car')
                          ->firstOrFail();

        $booking->payment_status = 'Success'; // Logika pemaksa status (jika masih diperlukan untuk PDF)

        $data = [
            'booking' => $booking,
            'userEmail' => $user->email
        ];

        $pdf = Pdf::loadView('frontend.history.pdf_history', $data);
        return $pdf->download('detail_booking_' . $booking->booking_code . '_' . \Carbon\Carbon::now()->format('Ymd_His') . '.pdf');
    }
}