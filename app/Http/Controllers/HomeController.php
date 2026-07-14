<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Booking;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard for admin or redirect user to homepage.
     */
    public function index()
    {
        if (auth()->user()->is_admin == 1) {
            // Data untuk admin dashboard
            $totalCars = Car::count();
            $totalBookings = Booking::count();
            $totalRevenue = Booking::where('payment_status', 'success')->sum('total_price');

            return view('home', compact('totalCars', 'totalBookings', 'totalRevenue'));
        }

        // Redirect user biasa ke halaman utama
        return redirect()->route('homepage');
    }
}
