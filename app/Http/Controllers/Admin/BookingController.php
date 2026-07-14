<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $bookings = Booking::with('car')->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     * (Saat ini tidak digunakan untuk Booking di Admin)
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * (Saat ini tidak digunakan untuk Booking di Admin)
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     * (Saat ini tidak digunakan untuk Booking di Admin)
     *
     * @param  \App\Models\Booking  $booking
     * @return void
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * (Saat ini tidak digunakan untuk Booking di Admin)
     *
     * @param  \App\Models\Booking  $booking
     * @return void
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * (Saat ini tidak digunakan untuk Booking di Admin)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Booking  $booking
     * @return void
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Update status pembayaran booking oleh Admin secara manual.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        // Validasi input status baru
        $request->validate([
            'payment_status' => 'required|string|in:Pending,Success,Failed', 
        ]);

        try {
            // Perbarui status pembayaran di database
            $booking->payment_status = $request->payment_status;
            $booking->save();

            return redirect()->back()->with('success', 'Status booking berhasil diperbarui.');

        } catch (\Exception $e) {
            \Log::error('Error updating booking status by admin: ' . $e->getMessage(), ['booking_id' => $booking->id, 'new_status' => $request->payment_status]);
            return redirect()->back()->with('error', 'Gagal memperbarui status booking: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->back()->with([
            'message' => 'berhasil dihapus',
            'alert-type' => 'danger'
        ]);
    }
}