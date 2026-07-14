@extends('frontend.layout')

@section('content')
<div class="site-section">
    <div class="container">
        <h2 class="mb-4 mt-5">Detail Booking: {{ $booking->booking_code }}</h2>

        <div class="row">
            <div class="col-md-8 mx-auto"> 
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0 text-center font-weight-bold">DriveMate</h4>
                    </div>
                    <div class="card-body">

                        {{-- Detail Booking --}}
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Kode Booking:</strong></div>
                            <div class="col-sm-8">{{ $booking->booking_code }}</div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Status Pembayaran:</strong></div>
                            <div class="col-sm-8">
                                @php
                                    $status = strtolower($booking->payment_status);
                                @endphp
                                @if($status === 'success')
                                    <span class="badge badge-success">Berhasil</span>
                                @elseif($status === 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @else
                                    <span class="badge badge-danger">Gagal</span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Total Tarif:</strong></div>
                            <div class="col-sm-8">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-sm-4"><strong>Tanggal Pesan:</strong></div>
                            <div class="col-sm-8">{{ \Carbon\Carbon::parse($booking->created_at)->format('d F Y H:i') }}</div>
                        </div>

                        {{-- Detail Mobil --}}
                        @if($booking->car)
                            <div class="row mb-2">
                                <div class="col-sm-4"><strong>Nama Mobil:</strong></div>
                                <div class="col-sm-8">{{ $booking->car->nama_mobil }}</div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-sm-4"><strong>Tarif Sewa/Hari:</strong></div>
                                <div class="col-sm-8">Rp{{ number_format($booking->car->price ?? 0, 0, ',', '.') }}</div>
                            </div>
                        @else
                            <div class="mb-4 text-danger">
                                Informasi mobil tidak tersedia.
                            </div>
                        @endif

                        {{-- Jadwal Sewa --}}
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Tanggal Mulai:</strong></div>
                            <div class="col-sm-8">{{ \Carbon\Carbon::parse($booking->start_date)->format('d F Y') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Tanggal Selesai:</strong></div>
                            <div class="col-sm-8">{{ \Carbon\Carbon::parse($booking->end_date)->format('d F Y') }}</div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-sm-4"><strong>Jumlah Hari:</strong></div>
                            <div class="col-sm-8">{{ \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) + 1 }} Hari</div>
                        </div>

                        {{-- Informasi Penyewa --}}
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Nama Lengkap:</strong></div>
                            <div class="col-sm-8">{{ $booking->nama_lengkap }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Email:</strong></div>
                            <div class="col-sm-8">{{ $booking->email }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Nomor Telepon:</strong></div>
                            <div class="col-sm-8">{{ $booking->nomer_wa }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong>Alamat:</strong></div>
                            <div class="col-sm-8">{{ $booking->alamat_lengkap }}</div>
                        </div>
                    </div>
                </div>

                {{-- Tombol Kembali dan Download PDF --}}
                <div class="text-center mt-4">
                    <a href="{{ route('cek-booking') }}" class="btn btn-secondary mr-2">
                        <i class="fa fa-arrow-left"></i> Kembali ke Riwayat
                    </a>
                    <a href="{{ route('cek-booking.download_pdf_detail', $booking->id) }}" class="btn btn-success no-print">
                        <i class="fa fa-file-pdf-o"></i> Unduh PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card-header h4 {
        font-size: 1.25rem;
    }
    .card-body strong {
        color: #555;
    }
    .badge {
        font-size: 0.9em;
        padding: 0.4em 0.8em;
    }

    @media print {
        body {
            margin: 0;
            padding: 0;
            font-size: 10pt;
        }
        .site-navbar,
        .site-footer,
        .no-print {
            display: none !important;
        }
        .site-section .container {
            width: 100%;
            padding: 0;
            margin: 0 auto;
        }
        .card {
            border: 1px solid #eee;
            margin-bottom: 10px;
            box-shadow: none !important;
        }
        .card-header {
            background-color: #f2f2f2 !important;
            color: #333 !important;
            border-bottom: 1px solid #eee;
        }
        .badge-success {
            background-color: #28a745 !important;
            color: white !important;
        }
        .badge-warning {
            background-color: #ffc107 !important;
            color: black !important;
        }
        .badge-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }
        .col-md-8.mx-auto {
            flex: 0 0 100%;
            max-width: 100%;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
    }
</style>
@endpush
