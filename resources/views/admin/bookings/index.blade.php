@extends('layouts.app')

@section('content')

    <section class="content pt-4">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Semua Data Booking</h3>
              </div>
              <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('message'))
                    <div class="alert alert-{{ session('alert-type') ?? 'info' }} alert-dismissible fade show" role="alert">
                        {{ session('message') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="data-table" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Nomer HP/Whatsapp</th>
                        <th>Mobil</th>
                        <th>Mulai Pinjam</th>
                        <th>Selesai Pinjam</th>
                        <th>Total Tarif</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $booking->nama_lengkap }}</td>
                                <td>{{ $booking->email }}</td>
                                <td>
                                    <a href="tel:{{ $booking->nomer_wa }}">{{ $booking->nomer_wa }}</a>
                                </td>
                                <td>{{ $booking->car->nama_mobil ?? '-' }}</td>

                                <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('d-m-Y') }}</td>

                                <td>Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>

                                <td>
                                    @if($booking->payment_status == 'Success')
                                        <span class="badge badge-success">Berhasil</span>
                                    @elseif($booking->payment_status == 'Pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($booking->payment_status == 'Failed')
                                        <span class="badge badge-danger">Gagal</span>
                                        <span class="badge badge-secondary">{{ $booking->payment_status }}</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="btn-group btn-group-sm">
                                        {{-- Form Hapus Booking --}}
                                        <form onclick="return confirm('Apakah Anda yakin ingin menghapus booking ini?')"
                                                action="{{ route('admin.bookings.destroy', $booking) }}"
                                                method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit"><i class="fa fa-trash"></i> Hapus</button>
                                        </form>

                                        {{-- Form Update Status Pembayaran --}}
                                        <form action="{{ route('admin.bookings.update_status', $booking) }}" method="POST" class="ml-1">
                                            @csrf
                                            @method('PUT')
                                            <select name="payment_status" class="form-control form-control-sm" onchange="this.form.submit()">
                                                <option value="Pending" {{ $booking->payment_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Success" {{ $booking->payment_status == 'Success' ? 'selected' : '' }}>Berhasil</option>
                                                <option value="Failed" {{ $booking->payment_status == 'Failed' ? 'selected' : '' }}>Gagal</option>
                                            </select>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Data Booking Kosong !</td>
                            </tr>
                        @endforelse
                    </tbody>
                    </table>
                </div>
              </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    @endsection

@push('style-alt')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.3/css/jquery.dataTables.min.css">
@endpush

@push('script-alt')
    <script
        src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU="
        crossorigin="anonymous"
    >
    </script>
    <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
        $("#data-table").DataTable();
    });
    </script>
@endpush