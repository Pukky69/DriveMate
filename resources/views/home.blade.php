@extends('layouts.app')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0 text-dark">Dashboard Admin</h1>
            </div></div></div></div>
<div class="content">
    <div class="container-fluid">

        {{-- Row untuk Info Boxes Utama --}}
        <div class="row">
            {{-- Info Box: Total Mobil Aktif --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-info">
                    <div class="inner">
                        <h3>{{ $totalCars ?? '0' }}</h3>
                        <p>Total Mobil Aktif</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <a href="{{ route('admin.cars.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            {{-- Info Box: Booking Selesai Bulan Ini --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-success">
                    <div class="inner">
                        <h3>{{ $totalBookings ?? '0' }}</h3>
                        <p>Total Booking</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <a href="{{ route('admin.bookings.index') }}" class="small-box-footer">
                        Kelola Booking <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            {{-- Info Box: Pendapatan Total (YTD) --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-warning">
                    <div class="inner">
                        <h3>Rp{{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                        <p>Pendapatan Total (YTD)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Laporan Keuangan <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

{{-- Info Box: TOTAL USER --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-danger">
                    <div class="inner">
                        <h3>{{ \App\Models\User::count() }}</h3>
                        <p>Total Pengguna Sistem</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                        Manajemen Pengguna <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>
        </div>
    </div>
    @endsection