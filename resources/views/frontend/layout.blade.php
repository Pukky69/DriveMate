<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>DriveMate | Sewa Mobil Harian & Mingguan</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="{{ asset('frontend/fonts/icomoon/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap-datepicker.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/jquery.fancybox.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/owl.theme.default.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/fonts/flaticon/font/flaticon.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/aos.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />

  <style>
    :root {
      --primary-color: #4A90E2; 
      --secondary-color: #6c757d;
      --text-color: #343a40;
      --light-bg: #f8f9fa;
      --white-color: #ffffff;
      --dark-blue: #0056b3;
    }

    body {
      font-family: 'Poppins', sans-serif;
      color: var(--text-color);
    }

    /* --- Header & Navigasi --- */
    .site-navbar {
      background-color: var(--white-color);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); 
      padding: 15px 0;
    }

    .site-logo a {
      font-weight: 700;
      font-size: 28px;
      color: var(--primary-color) !important;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .site-logo a:hover {
      color: var(--dark-blue) !important;
    }

    .site-menu .nav-link {
      font-size: 14px;
      padding: 10px 15px;
      text-transform: uppercase;
      font-weight: 500;
      letter-spacing: 0.7px;
      color: var(--text-color) !important;
      border-radius: 5px;
      transition: all 0.3s ease;
    }

    .site-menu .nav-link:hover,
    .site-menu .nav-link.active {
      color: var(--primary-color) !important;
      background-color: rgba(74, 144, 226, 0.08); 
      text-decoration: none; 
    }

    .site-mobile-menu .site-menu .nav-link {
      padding: 12px 15px;
      font-size: 16px;
    }

    /* --- Dropdown Pengguna --- */
    .navbar .dropdown-menu {
      border-radius: 8px;
      font-size: 14px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      border: none;
      min-width: 180px;
    }

    .dropdown-menu li button,
    .dropdown-item {
      width: 100%;
      text-align: left;
      padding: 10px 15px;
      transition: background-color 0.2s ease, color 0.2s ease;
      display: flex; 
      align-items: center;
    }

    .dropdown-menu li button:hover,
    .dropdown-item:hover {
      background-color: var(--primary-color);
      color: var(--white-color);
    }

    .dropdown-item .icon {
      margin-right: 10px;
      font-size: 16px;
    }

    /* Gaya khusus untuk dropdown saat login */
    .nav-item.dropdown .nav-link.dropdown-toggle {
        display: flex;
        align-items: center;
        padding: 8px 12px; 
        background-color: rgba(74, 144, 226, 0.05); 
        border-radius: 20px; /* Bentuk kapsul */
        color: var(--primary-color) !important;
        font-weight: 600;
        text-transform: none; 
        letter-spacing: normal;
    }
    .nav-item.dropdown .nav-link.dropdown-toggle:hover {
        background-color: rgba(74, 144, 226, 0.1);
        color: var(--dark-blue) !important;
    }
    .nav-item.dropdown .nav-link.dropdown-toggle::after {
        margin-left: 8px; 
        font-size: 12px;
    }


    /* --- Tombol --- */
    .btn-primary.btn-white {
      background: var(--white-color);
      color: var(--primary-color);
      border: 2px solid var(--white-color);
      padding: 10px 25px;
      border-radius: 50px; 
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-primary.btn-white:hover {
      background: rgba(255, 255, 255, 0.9);
      color: var(--dark-blue);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .btn-light.text-primary {
      background: var(--white-color);
      color: var(--primary-color) !important;
      border: 2px solid var(--white-color);
      padding: 12px 30px;
      border-radius: 50px; 
      font-weight: 600;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }

    .btn-light.text-primary:hover {
      background: var(--primary-color);
      color: var(--white-color) !important;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    /* --- CTA Section --- */
    .site-section.bg-primary {
      background-color: var(--primary-color) !important;
      padding: 80px 0; 
      text-align: center;
      color: var(--white-color);
      position: relative;
      overflow: hidden;
    }

    .site-section.bg-primary h2 {
      font-weight: 700;
      font-size: 38px;
      margin-bottom: 10px;
    }

    .site-section.bg-primary p {
      font-size: 18px;
      opacity: 0.9;
    }

    @media (min-width: 992px) {
      .site-section.bg-primary .row {
        align-items: center;
        justify-content: space-between;
      }
      .site-section.bg-primary .col-lg-7,
      .site-section.bg-primary .col-lg-5 {
        text-align: left;
      }
    }


    /* --- Footer --- */
    .site-footer {
      background: var(--light-bg);
      padding: 80px 0 40px 0;
      color: var(--text-color);
    }

    .footer-heading {
      font-weight: 600;
      font-size: 18px;
      margin-bottom: 25px;
      color: var(--primary-color);
    }

    .site-footer p {
      font-size: 15px;
      line-height: 1.7;
      color: var(--secondary-color);
    }

    .site-footer ul.list-unstyled li a {
      color: var(--secondary-color);
      text-decoration: none;
      transition: color 0.3s ease;
      font-size: 15px;
      padding: 5px 0;
      display: block;
    }

    .site-footer ul.list-unstyled li a:hover {
      color: var(--primary-color);
    }

    .site-footer .social li {
      display: inline-block;
      margin-right: 15px;
    }

    .site-footer .social li a {
      display: inline-block;
      width: 40px;
      height: 40px;
      line-height: 40px;
      text-align: center;
      background: var(--primary-color);
      color: var(--white-color);
      border-radius: 50%;
      transition: all 0.3s ease;
      font-size: 18px;
    }

    .site-footer .social li a:hover {
      background: var(--dark-blue);
      transform: translateY(-3px);
    }

    .site-footer .border-top {
      border-color: rgba(0, 0, 0, 0.08) !important;
      margin-top: 50px;
      padding-top: 30px;
    }

    .site-footer .mb-0 {
      font-size: 14px;
      color: var(--secondary-color);
    }

    /* Responsive adjustments */
    @media (max-width: 991.98px) {
      .site-menu .nav-link {
        font-size: 15px;
        padding: 10px;
      }
      .site-section.bg-primary {
        padding: 60px 0;
      }
      .site-section.bg-primary h2 {
        font-size: 32px;
      }
      .site-section.bg-primary p {
        font-size: 16px;
      }
      .site-footer {
        padding: 60px 0 30px 0;
      }
      .footer-heading {
        margin-bottom: 15px;
      }
      .site-footer .social {
        margin-bottom: 20px;
      }

      /* Adjust login dropdown on mobile */
      .site-mobile-menu .nav-item.dropdown .nav-link.dropdown-toggle {
          background-color: transparent;
          color: var(--text-color) !important;
          padding-left: 0;
          font-weight: 500;
      }
    }
  </style>
</head>

<body>
  <div class="site-wrap" id="home-section">
    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>

    <header class="site-navbar site-navbar-target" role="banner">
      <div class="container">
        <div class="row align-items-center position-relative">
          <div class="col-3">
            <div class="site-logo">
              <a href="{{ url('/') }}"><strong>DriveMate</strong></a>
            </div>
          </div>

          <div class="col-9 text-right">
            <span class="d-inline-block d-lg-none">
              <a href="#" class="site-menu-toggle js-menu-toggle py-5">
                <span class="icon-menu h3 text-black"></span>
              </a>
            </span>

            <nav class="site-navigation text-right ml-auto d-none d-lg-block" role="navigation">
              <ul class="site-menu main-menu js-clone-nav ml-auto">
                <li><a href="{{ url('/') }}" class="nav-link">BERANDA</a></li>
                <li><a href="{{ url('daftar-mobil') }}" class="nav-link">DAFTAR MOBIL</a></li>
                <li><a href="{{ url('blog') }}" class="nav-link">BLOG</a></li>
                <li><a href="{{ url('tentang-kami') }}" class="nav-link">TENTANG KAMI</a></li>
                {{-- <li><a href="{{ route('cek-booking') }}" class="nav-link">HISTORY BOOKING</a></li> --}} <li><a href="{{ url('kontak') }}" class="nav-link">KONTAK</a></li>

                @auth
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="icon-person"></span> {{ Auth::user()->name }}
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="{{ route('cek-booking') }}"><span class="icon-bookmark_border icon"></span> History Booking</a></li>
                    <li><hr class="dropdown-divider"></li> <li>
                      <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item"><span class="icon-power_settings_new icon"></span> Logout</button>
                      </form>
                    </li>
                  </ul>
                </li>
                @endauth

                @guest
                <li><a href="{{ route('login') }}" class="nav-link">LOGIN</a></li>
                @endguest
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </header>

    @yield('content')

    <div class="site-section bg-primary py-5 text-white">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7 mb-4 mb-lg-0">
            <h2 class="mb-0">Siap untuk petualangan berikutnya?</h2>
            <p class="mb-0">Pesan mobilmu sekarang dan nikmati perjalanan nyaman tanpa ribet!</p>
          </div>
          <div class="col-lg-5 text-lg-right text-center">
            <a href="{{ url('daftar-mobil') }}" class="btn btn-light text-primary">Sewa Sekarang</a>
          </div>
        </div>
      </div>
    </div>

    <footer class="site-footer">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 mb-5 mb-lg-0">
            <h2 class="footer-heading">Tentang Kami</h2>
            <p>{{ $setting->footer_description ?? 'DriveMate menyediakan layanan sewa mobil terpercaya dengan pilihan kendaraan yang beragam untuk memenuhi semua kebutuhan perjalanan Anda.' }}</p>
            <ul class="list-unstyled social d-flex">
              <li><a href="{{ $setting->facebook ?? '#' }}"><span class="icon-facebook"></span></a></li>
              <li><a href="{{ $setting->instagram ?? '#' }}"><span class="icon-instagram"></span></a></li>
              <li><a href="{{ $setting->twitter ?? '#' }}"><span class="icon-twitter"></span></a></li>
              <li><a href="{{ $setting->linkedin ?? '#' }}"><span class="icon-linkedin"></span></a></li>
            </ul>
          </div>
          <div class="col-lg-8">
            <div class="row">
              <div class="col-md-3 col-6 mb-4 mb-md-0">
                <h2 class="footer-heading">Menu</h2>
                <ul class="list-unstyled">
                  <li><a href="{{ url('/') }}">Beranda</a></li>
                  <li><a href="{{ url('daftar-mobil') }}">Daftar Mobil</a></li>
                  <li><a href="{{ url('blog') }}">Blog</a></li>
                  <li><a href="{{ url('tentang-kami') }}">Tentang Kami</a></li>
                </ul>
              </div>
              <div class="col-md-3 col-6 mb-4 mb-md-0">
                <h2 class="footer-heading">Panduan</h2>
                <ul class="list-unstyled">
                  <li><a href="#">FAQ</a></li>
                  <li><a href="#">Syarat & Ketentuan</a></li>
                </ul>
              </div>
              <div class="col-md-3 col-6 mb-4 mb-md-0">
                <h2 class="footer-heading">Dukungan</h2>
                <ul class="list-unstyled">
                  <li><a href="{{ url('kontak') }}">Kontak</a></li>
                  <li><a href="#">Bantuan</a></li>
                </ul>
              </div>
              <div class="col-md-3 col-6 mb-4 mb-md-0">
                <h2 class="footer-heading">Perusahaan</h2>
                <ul class="list-unstyled">
                  <li><a href="#">Karier</a></li>
                  <li><a href="#">Berita</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center pt-4 border-top">
          <p class="mb-0">&copy; {{ date('Y') }} DriveMate.</p>
        </div>
      </div>
    </footer>
  </div>

  <script src="{{ asset('frontend/js/jquery-3.3.1.min.js') }}"></script>
  <script src="{{ asset('frontend/js/popper.min.js') }}"></script>
  <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.sticky.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.waypoints.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.animateNumber.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.fancybox.min.js') }}"></script>
  <script src="{{ asset('frontend/js/bootstrap-datepicker.min.js') }}"></script>
  <script src="{{ asset('frontend/js/aos.js') }}"></script>
  <script src="{{ asset('frontend/js/main.js') }}"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @stack('script-alt')
</body>
</html>