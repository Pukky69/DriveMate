@extends('frontend.layout')

@section('content')
<div class="hero inner-page" style="background-image: url('{{ asset('frontend/images/hero_1_a.jpg') }}');">
    <div class="container">
        <div class="row align-items-end justify-content-center text-center">
            <div class="col-lg-7">
                <div class="intro">
                    <h1><strong>Tentang Kami</strong></h1>
                    <div class="custom-breadcrumbs"><a href="{{ url('/') }}">Beranda</a> <span class="mx-2">/</span> <strong>Tentang</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="site-section section-gap">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 order-lg-2">
                <div data-aos="fade-up-right" class="aos-init aos-animate">
                    <img src="{{ asset('frontend/images/logodrive_mate.png') }}" alt="Tentang DriveMate" class="img-fluid rounded shadow-lg">
                </div>
            </div>
            <div class="col-lg-5 mr-auto order-lg-1 text-center text-lg-left">
                <h2 class="section-heading mb-4">Mengenal DriveMate</h2>
                <p class="lead">{{ $setting->tentang_perusahaan }}</p>
            </div>
        </div>
    </div>
</div>

<div class="site-section bg-light py-4 py-md-5">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-md-8 section-heading">
                <h2 class="mb-3">Tim Kami</h2>
                <p class="lead">Kenali para profesional di balik kesuksesan DriveMate.</p>
            </div>
        </div>
        <div class="row align-items-stretch justify-content-center">

        @foreach($teams as $team)
          <div class="col-lg-4 col-md-6 mb-4" {{-- Mengurangi mb-5 jadi mb-4 --}}
               data-aos="{{ $loop->iteration % 3 == 0 ? 'fade-up' : ($loop->iteration % 3 == 1 ? 'fade-left' : 'fade-right') }}"
               data-aos-delay="{{ ($loop->iteration - 1) * 50 }}">
            <div class="team-member text-center h-100 p-4 rounded shadow-sm bg-white">
                <img style="object-fit:cover; height: 100px; width:100px; border-radius: 50%; margin-bottom: 15px; border: 3px solid #fff; box-shadow: 0 0 8px rgba(0,0,0,0.1);" src="{{ Storage::url($team->photo) }}" alt="{{ $team->nama }}" class="img-fluid mx-auto d-block">

                <div class="team-member-contents">
                    <span class="d-block text-muted mb-1 text-uppercase font-weight-bold" style="font-size: 0.85em;">{{ $team->jabatan }}</span>
                    <h3 class="mb-1" style="font-size: 1.3em;">{{ $team->nama }}</h3>
                    <p class="text-secondary" style="font-size: 0.9em;">{{ $team->bio }}</p> 
                </div>
            </div>
          </div>
        @endforeach

        </div>
    </div>
</div>

<div class="site-section section-gap">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div data-aos="fade-up-right" class="aos-init aos-animate">
                    <img src="{{ asset('frontend/images/logodrive_mate.png') }}" alt="Sejarah DriveMate" class="img-fluid rounded shadow-lg">
                </div>
            </div>
            <div class="col-lg-5 ml-auto text-center text-lg-left">
                <h2 class="section-heading mb-4">Perjalanan Sejarah Kami</h2>
                <p class="lead">{{ $setting->sejarah_perusahaan }}</p>
            </div>
        </div>
    </div>
</div>
@endsection