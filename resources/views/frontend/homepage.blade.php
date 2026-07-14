@extends('frontend.layout')

@section('content')
<div class="hero" style="background-image: url('{{ asset('frontend/images/hero_1_a.jpg') }}')">
    <div class="container">
      <div class="row align-items-center justify-content-center">
        <div class="col-lg-10">
          <div class="row mb-5">
            <div class="col-lg-7 intro">
              <h1><strong>Sewa Mobil</strong> Dengan Satu Sentuhan.</h1>
            </div>
          </div>

          <form class="trip-form" method="get" action="{{ route('car.index') }}">
            <div class="row align-items-center">
              <div class="mb-3 mb-md-0 col-md-4">
                <select name="category_id" id="category_id" class="custom-select form-control">
                  <option value="">Pilih Kategori Mobil</option>
                  @foreach($types as $type)
                    <option value="{{ $type->id }}">{{ $type->nama }}</option>
                  @endforeach
                </select>
              </div>
              <div class="mb-3 mb-md-0 col-md-4">
                <select name="penumpang" id="penumpang" class="custom-select form-control">
                  <option value="">Jumlah Penumpang</option>
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                  <option value="6">6</option>
                  <option value="7">7</option>
                </select>
              </div>

              <div class="mb-3 mb-md-0 col-md-4">
                <input
                  type="submit"
                  value="Cari"
                  class="btn btn-primary btn-block py-3"
                />
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="site-section">
    <div class="container">
      <h2 class="section-heading"><strong>Cara Pemesanan</strong></h2>
      <p class="mb-5">Langkah yang mudah untuk menyewa mobil</p>

      <div class="row mb-5">
        <div class="col-lg-4 mb-4 mb-lg-0">
          <div class="step">
            <span>1</span>
            <div class="step-inner">
              <span class="number text-primary">01.</span>
              <h3>Pilih Mobil</h3>
              <p>
                Pilih jenis mobil yang sesuai dengan kebutuhan perjalanan Anda dari pilihan armada yang
                tersedia.
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4 mb-lg-0">
          <div class="step">
            <span>2</span>
            <div class="step-inner">
              <span class="number text-primary">02.</span>
              <h3>Isi Form</h3>
              <p>
                Isi formulir data diri dan tentukan durasi sewa yang diinginkan
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4 mb-lg-0">
          <div class="step">
            <span>3</span>
            <div class="step-inner">
              <span class="number text-primary">03.</span>
              <h3>Pembayaran</h3>
              <p>
                Lakukan pembayaran melalui metode yang Anda pilih. Setelah
                pembayaran berhasil, Anda bisa mengeceknya di history booking.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="site-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7 text-center order-lg-2">
          <div class="img-wrap-1 mb-5">
            <img
              src="{{ asset('frontend/images/logodrive_mate.png') }}"
              alt="Image"
              class="img-fluid"
            />
          </div>
        </div>
        <div class="col-lg-4 ml-auto order-lg-1">
          <h3 class="mb-4 section-heading">
            <strong>Kami berkomitmen untuk memberikan pelayanan terbaik</strong>
          </h3>
          <p class="mb-5">
            Setiap pelanggan adalah prioritas kami. Dengan armada yang terawat, proses pemesanan yang mudah, dan layanan pelanggan
            yang responsif, kami siap memastikan perjalanan Anda berjalan lancar dan menyenangkan.
          </p>

          <p><a href="#" class="btn btn-primary">Kontak Kami</a></p>
        </div>
      </div>
    </div>
  </div>
@endsection