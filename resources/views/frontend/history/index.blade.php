@extends('frontend.layout')

@section('content')
<div class="site-section">
    <div class="container">
        <h2 class="mb-4 mt-5">Riwayat Booking Anda</h2>
        
        @if($bookings->isNotEmpty() && Auth::check())
            <div class="alert alert-info">
                Menampilkan data booking untuk email: <strong>{{ Auth::user()->email }}</strong>
            </div>
        @endif

        @if($bookings->isEmpty())
            <div class="alert alert-danger">
                Tidak ada data booking untuk akun ini.
            </div>
        @else
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode Booking</th>
                            <th>Nama Mobil</th>
                            <th>Nama</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Total</th>
                            <th>Status Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_code }}</td>
                                {{-- Pastikan relasi 'car' di-load di controller dengan ->with('car') --}}
                                <td>{{ $booking->car->nama_mobil ?? '-' }}</td>
                                <td>{{ $booking->nama_lengkap }}</td>
                                <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') }}</td>
                                <td>Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td>
                                    @if($booking->payment_status === 'Success')
                                        <span class="badge badge-success">Berhasil</span>
                                    @elseif($booking->payment_status === 'Pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @else
                                        <span class="badge badge-danger">Gagal</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('cek-booking.detail', $booking->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Tambahkan atau sesuaikan gaya CSS khusus untuk halaman ini jika diperlukan */
    /* Misalnya, gaya untuk tombol detail */
    .btn-sm {
        padding: .25rem .5rem;
        font-size: .875rem;
        line-height: 1.5;
        border-radius: .2rem;
    }

    /* CSS untuk menyembunyikan elemen saat dicetak (jika Anda ingin cetak halaman ini juga) */
    @media print {
        body {
            margin: 0;
            padding: 0;
            font-size: 10pt;
        }
        .site-navbar,
        .site-footer,
        .alert, /* sembunyikan alert info/danger saat dicetak */
        .btn, /* sembunyikan semua tombol saat dicetak */
        .no-print /* jika ada elemen lain yang Anda tambahkan kelas no-print */
        {
            display: none !important;
        }

        .site-section .container {
            width: 100%;
            padding: 0;
            margin: 0 auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        thead {
            display: table-header-group;
        }
        tr {
            page-break-inside: avoid;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
    }
</style>
@endpush