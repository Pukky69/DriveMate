@extends('layouts.app')

@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Mobil</h3>
                        {{-- Tombol Tambah Mobil --}}
                        <a href="{{ route('admin.cars.create')}}" class="btn btn-success shadow-sm float-right">
                            <i class="fa fa-plus"></i> Tambah
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="data-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Gambar Mobil</th>
                                        <th>Type Mobil</th>
                                        <th>Tarif Sewa</th>
                                        <th>Jumlah Penumpang</th>
                                        <th>Jumlah Pintu</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cars as $car)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $car->nama_mobil }}</td>
                                            <td>
                                                <a target="_blank" href="{{ Storage::url($car->image) }}">
                                                    <img width="80" src="{{ Storage::url($car->image) }}" alt="{{ $car->nama_mobil }}">
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">
                                                    @if ($car->type)
                                                        {{ $car->type->nama }}
                                                    @else
                                                        Tipe tidak tersedia
                                                    @endif
                                                </span>
                                            </td>
                                            <td>Rp{{ number_format($car->price, 0,",",".") }}</td>
                                            <td>{{ $car->penumpang }}</td>
                                            <td>{{ $car->pintu }}</td>
                                            <td>{{ $car->statusLabel() }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    {{-- Tombol Edit --}}
                                                    <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-sm btn-primary">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    {{-- Tombol Hapus --}}
                                                    <form onclick="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')"
                                                          action="{{ route('admin.cars.destroy', $car) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger" type="submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">Tidak ada data mobil.</td>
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
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"
            integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU="
            crossorigin="anonymous">
    </script>
    <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#data-table").DataTable();
        });
    </script>
@endpush