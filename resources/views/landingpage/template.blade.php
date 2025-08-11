<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Petro Fishing Club</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link rel="shortcut icon" href="{{ asset('public/assets/images/favicon.ico') }}" type="image/x-icon">
  <link href="{{asset('public/assets/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{asset('public/assets/assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{asset('public/assets/assets/vendor/aos/aos.css')}}" rel="stylesheet">
  <link href="{{asset('public/assets/assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
  <link href="{{asset('public/assets/assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Main CSS File -->
  <link href="{{asset('public/assets/assets/css/main.css')}}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: iLanding
  * Template URL: https://bootstrapmade.com/ilanding-bootstrap-landing-page-template/
  * Updated: Nov 12 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  
</head>
<style>
    .rank-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-bottom: 1rem;
        background: #fff;
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
    }
    .rank-number {
        font-size: 2rem;
        font-weight: bold;
        margin-right: 1rem;
    }
    .rank-content {
        flex: 1;
    }
    .rank-weight {
        font-size: 1.25rem;
        font-weight: bold;
    }
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .card-img-top {
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }
    .badge-red {
        background-color: #ff4d4d;
        font-size: 0.8rem;
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 0.3rem 0.6rem;
        border-radius: 5px;
        color: white;
    }
    .carousel-item {
        text-align: left;
    }
    .carousel-control-prev, .carousel-control-next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: #0d83fd;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

        /* Atur posisi tombol lebih ke samping */
    .carousel-control-prev {
        left: -40px;
    }
    .carousel-control-next {
        right: -40px;
    }

    .carousel-inner .card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
    }

    #clock {
        font-size: 48px;
        margin-bottom: 20px;
    }
</style>

<body class="index-page">
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="#" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img class="sitename" src="{{asset('public/assets/images/logo/logo_01.png')}}" alt="">
      </a>
      
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('home') }}#hero">Home</a></li>
          <li><a href="{{ route('home') }}#strike">Klasemen</a></li>
          <li><a href="{{ route('home') }}#event">Event</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
      @php
          $event = App\Http\Controllers\LandingPageController::currentEvent();
      @endphp
      @if ($event)
        <a href="{{ route('denah.lapak', $event->id_perlombaan) }}" target="blank" class="btn-getstarted">
          Info Lapak
        </a>
      @else
        <a href="#" class="btn-getstarted" style="opacity: 0%">
          Info Lapak
        </a>
      @endif
    </div>
  </header>

  @yield('content')

  <footer id="footer" class="footer">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <img src="{{asset('public/assets/images/logo/logo_01.png')}}" alt="">
          </a>
          <div class="footer-contact pt-3">
            <p>Platform online yang menyediakan</p>
            <p>informasi dan layanan terkait aktivitas</p>
            <p>memancing di Kolam Pancing Petrokimia Gresik.</p>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Halaman</h4>
          <ul>
            <li><a href="{{ route('home') }}#hero">Home</a></li>
            <li><a href="{{ route('home') }}#strike">Klasemen</a></li>
            <li><a href="{{ route('home') }}#event">Event</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-3 footer-links">
          <h4>Kontak</h4>
          <ul>
            <li><a href="tel:+6282122914844"><i class="bi bi-telephone"></i> +62 821-2291-4844</a></li>
            <li><a href="mailto:petrokimiafishingclub1@gmail.com"><i class="bi bi-envelope"></i> petrokimiafishingclub1@gmail.com</a></li>
            <li><a href="https://maps.app.goo.gl/89qr4WjaNvrnSPHcA" target="_blank"><i class="bi bi-geo-alt"></i> Jarangkuwung, Tlogopojok, Gresik - Jawa Timur</a></li>
          </ul>
          <div class="footer-newsletter d-none d-xl-block">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.7599621571826!2d112.63177961095693!3d-7.153728392820866!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd8010006bc113d%3A0x39b75bb5086b857c!2sKolam%20pancing%20Petrokimia%20Gresik!5e0!3m2!1sen!2sid!4v1735181508747!5m2!1sen!2sid" width="600" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>Copyright &copy; <span>{{ date('Y') }} Petrokimia Fishing Club (PFC)</span></p>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{asset('public/assets/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('public/assets/assets/vendor/php-email-form/validate.js')}}"></script>
  <script src="{{asset('public/assets/assets/vendor/aos/aos.js')}}"></script>
  <script src="{{asset('public/assets/assets/vendor/glightbox/js/glightbox.min.js')}}"></script>
  <script src="{{asset('public/assets/assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
  <script src="{{asset('public/assets/assets/vendor/purecounter/purecounter_vanilla.js')}}"></script>

  <!-- Main JS File -->
  <script src="{{asset('public/assets/assets/js/main.js')}}"></script>
@include('landingpage.script')
@yield('script')
</body>

</html>