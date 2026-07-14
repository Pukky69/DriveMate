<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking - {{ $booking->booking_code ?? 'N/A' }}</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 10pt;
            line-height: 1.5;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        .header-section {
            background-color: #0056b3; 
            color: white;
            padding: 10px 0;
            text-align: center;
            font-weight: bold;
            font-size: 1.3em;
            margin-bottom: 25px;
        }
        .info-group {
            margin-bottom: 15px;
            padding: 5px 0;
            border-bottom: 1px solid #eee; 
        }
        .info-group:last-child {
            border-bottom: none; 
        }
        .info-item {
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            width: 150px; 
            display: inline-block;
        }
        .info-value {
            display: inline-block;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 5px;
            color: white;
            font-size: 0.8em;
            display: inline-block; 
        }
        .badge-success { background-color: #28a745; }
        .badge-warning { background-color: #ffc107; color: #333; }
        .badge-danger { background-color: #dc3545; }

        .footer-text {
            text-align: right;
            font-size: 0.7em;
            color: #666;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="header-section">DriveMate</div>

    <h1>Detail Booking: {{ $booking->booking_code ?? 'N/A' }}</h1>

    <div class="info-group">
        <div class="info-item"><span class="info-label">Kode Booking:</span> <span class="info-value">{{ $booking->booking_code ?? 'N/A' }}</span></div>
        <div class="info-item"><span class="info-label">Status Pembayaran:</span> <span class="info-value">
            @if($booking->payment_status === 'Success') <span class="badge badge-success">Berhasil</span>
            @elseif($booking->payment_status === 'Pending') <span class="badge badge-warning">Pending</span>
            @else <span class="badge badge-danger">Gagal</span>
            @endif
        </span></div>
        <div class="info-item"><span class="info-label">Total Tarif:</span> <span class="info-value">Rp{{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</span></div>
        <div class="info-item"><span class="info-label">Tanggal Pesan:</span> <span class="info-value">{{ \Carbon\Carbon::parse($booking->created_at)->format('d F Y H:i') ?? 'N/A' }}</span></div>
    </div>

    @if($booking->car)
        <div class="info-group">
            <div class="info-item"><span class="info-label">Nama Mobil:</span> <span class="info-value">{{ $booking->car->nama_mobil ?? 'N/A' }}</span></div>
            <div class="info-item"><span class="info-label">Tarif Sewa/Hari:</span> <span class="info-value">Rp{{ number_format($booking->car->price ?? 0, 0, ',', '.') }}</span></div>
        </div>
    @else
        <p>Informasi mobil tidak tersedia.</p>
    @endif

    <div class="info-group">
        <div class="info-item"><span class="info-label">Tanggal Mulai:</span> <span class="info-value">{{ \Carbon\Carbon::parse($booking->start_date)->format('d F Y') ?? 'N/A' }}</span></div>
        <div class="info-item"><span class="info-label">Tanggal Selesai:</span> <span class="info-value">{{ \Carbon\Carbon::parse($booking->end_date)->format('d F Y') ?? 'N/A' }}</span></div>
        <div class="info-item"><span class="info-label">Jumlah Hari:</span> <span class="info-value">{{ (\Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) + 1) ?? 'N/A' }} Hari</span></div>
    </div>

    <div class="info-group">
        <div class="info-item"><span class="info-label">Nama Lengkap:</span> <span class="info-value">{{ $booking->nama_lengkap ?? 'N/A' }}</span></div>
        <div class="info-item"><span class="info-label">Email:</span> <span class="info-value">{{ $booking->email ?? 'N/A' }}</span></div>
        <div class="info-item"><span class="info-label">Nomor Telepon:</span> <span class="info-value">{{ $booking->nomer_wa ?? 'N/A' }}</span></div>
        <div class="info-item"><span class="info-label">Alamat:</span> <span class="info-value">{{ $booking->alamat_lengkap ?? 'N/A' }}</span></div>
    </div>

    <div class="footer-text">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>
</body>
</html>