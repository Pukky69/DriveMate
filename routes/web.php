<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentGate;
use App\Http\Controllers\Frontend\CekBookingController;
use App\Http\Controllers\MidtransCallbackController;
use App\Http\Controllers\UserController; 
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\Admin\CarController; 
use App\Http\Controllers\Admin\TypeController; 
use App\Http\Controllers\Admin\TeamController; 
use App\Http\Controllers\Admin\SettingController; 
use App\Http\Controllers\Admin\ContactController; 
use App\Http\Controllers\Admin\BookingController; 
use App\Http\Controllers\Admin\BlogController; 
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// --- Frontend Public Routes ---
Route::get('/', [\App\Http\Controllers\Frontend\HomepageController::class,'index'])->name('homepage');
Route::get('daftar-mobil', [\App\Http\Controllers\Frontend\CarController::class,'index'])->name('car.index');
Route::get('daftar-mobil/{car}', [\App\Http\Controllers\Frontend\CarController::class,'show'])->name('car.show');
Route::post('daftar-mobil', [\App\Http\Controllers\Frontend\CarController::class,'store'])->name('car.store');
Route::get('blog', [\App\Http\Controllers\Frontend\BlogController::class,'index'])->name('blog.index');
Route::get('blog/{blog:slug}', [\App\Http\Controllers\Frontend\BlogController::class,'show'])->name('blog.show');
Route::get('tentang-kami',[\App\Http\Controllers\Frontend\AboutController::class,'index']);
Route::get('kontak', [\App\Http\Controllers\Frontend\ContactController::class,'index']);
Route::post('kontak', [\App\Http\Controllers\Frontend\ContactController::class,'store'])->name('contact.store');

// --- Authentication Routes ---
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// --- Booking & PDF Routes (Dilindungi oleh middleware 'auth') ---
Route::middleware(['auth'])->group(function () {
    Route::get('/cek-booking', [CekBookingController::class, 'cekBookings'])->name('cek-booking');
    Route::get('/cek-booking/{id}', [CekBookingController::class, 'showBookingDetail'])->name('cek-booking.detail');
    Route::get('/cek-booking/{id}/download-pdf', [CekBookingController::class, 'downloadBookingPdfDetail'])->name('cek-booking.download_pdf_detail');
});


// --- Admin Routes (Dilindungi oleh middleware 'auth' dan 'is_admin') ---
Route::group(['middleware' => ['auth','is_admin'],'prefix' => 'admin','as' => 'admin.'],function () {
    Route::resource('users', UserController::class);

    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::resource('cars', CarController::class);
    Route::resource('types', TypeController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('settings', SettingController::class)->only(['index','store','update']);
    Route::resource('contacts', ContactController::class)->only(['index','destroy']);
    Route::resource('bookings', BookingController::class)->only(['index','destroy']);
    Route::put('bookings/{booking}/update-status', [BookingController::class, 'updateStatus'])->name('bookings.update_status');
    Route::resource('blogs', BlogController::class);
});

// --- Payment Related Routes ---
Route::post('/payment/process', [PaymentGate::class, 'process'])->name('payment.process');

// --- Midtrans Webhook (Callback Notifikasi) Route ---
Route::post('/midtrans-callback', [MidtransCallbackController::class, 'receiveNotification'])->name('midtrans.callback')->middleware('midtrans.callback');