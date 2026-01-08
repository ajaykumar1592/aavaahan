<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light-style layout-navbar-fixed layout-wide"
  dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="front-pages">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('title', 'Welcome') - Aavahan</title>

  <meta name="description" content="" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />

  <!-- Core CSS -->
  @vite(['resources/assets/vendor/fonts/iconify/iconify.css', 'resources/assets/vendor/scss/core.scss', 'resources/assets/css/demo.css', 'resources/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.scss', 'resources/css/app.scss'])

  <!-- Helpers -->
  <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/js/config.js') }}"></script>

  @yield('styles')
</head>

<body>
  <!-- Navbar: Start -->
  <nav class="layout-navbar shadow-none py-0">
    <div class="container">
      <div class="navbar navbar-expand-lg landing-navbar px-3 px-lg-4">
        <!-- Menu logo wrapper: Start -->
        <div class="navbar-brand app-brand demo d-flex py-0 py-lg-2 me-4">
          <!-- Mobile menu toggle: Start-->
          <button class="navbar-toggler border-0 px-0 me-2" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="tf-icons bx bx-menu bx-sm align-middle"></i>
          </button>
          <!-- Mobile menu toggle: End-->
          <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
              <!-- SVG Logo could go here -->
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2 ps-1">Aavahan</span>
          </a>
        </div>
        <!-- Menu logo wrapper: End -->
        <!-- Menu wrapper: Start -->
        <div class="collapse navbar-collapse landing-nav-menu" id="navbarSupportedContent">
          <button class="navbar-toggler border-0 text-reset" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="tf-icons bx bx-x bx-sm"></i>
          </button>
          <ul class="navbar-nav me-auto">
            <li class="nav-item">
              <a class="nav-link fw-medium" aria-current="page" href="{{ url('/') }}">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link fw-medium" href="{{ route('vehicles.index') }}">Vehicles</a>
            </li>
            <li class="nav-item">
              <a class="nav-link fw-medium" href="{{ route('how-it-works') }}">How It Works</a>
            </li>
            <li class="nav-item">
              <a class="nav-link fw-medium" href="{{ route('contact') }}">Contact</a>
            </li>
            <li class="nav-item">
              <a class="nav-link fw-medium" href="{{ route('faq') }}">FAQ</a>
            </li>
          </ul>
        </div>
        <div class="landing-menu-overlay d-lg-none"></div>
        <!-- Menu wrapper: End -->
        <!-- Toolbar: Start -->
        <ul class="navbar-nav flex-row align-items-center ms-auto">

          <!-- Navbar: User/Auth -->
          @auth
            <li>
              <a href="{{ Auth::user()->hasRole('admin') ? route('admin.dashboard') : (Auth::user()->hasRole('owner') ? route('owner.dashboard') : route('renter.dashboard')) }}"
                class="btn btn-primary btn-sm">
                Dashboard
              </a>
            </li>
          @else
            <li class="nav-item me-2">
              <a href="{{ route('login') }}" class="btn btn-label-primary btn-sm">Login</a>
            </li>
            <li class="nav-item">
              <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
            </li>
          @endauth
          <!-- Navbar: User/Auth -->
        </ul>
        <!-- Toolbar: End -->
      </div>
    </div>
  </nav>
  <!-- Navbar: End -->

  <!-- Sections:Start -->
  <div data-bs-spy="scroll" class="scrollspy-example">
    @yield('content')
  </div>
  <!-- / Sections:End -->

  <!-- Footer: Start -->
  <footer class="landing-footer bg-body footer-text">
    <div class="footer-top position-relative overflow-hidden z-1">
      <div class="container">
        <div class="row gx-0 gy-4 g-lg-5">
          <div class="col-lg-5">
            <a href="{{ url('/') }}" class="app-brand-link mb-4">
              <span class="app-brand-text demo footer-link fw-bold ms-2 ps-1">Aavahan</span>
            </a>
            <p class="footer-text footer-logo-description mb-4">
              Your trusted vehicle rental platform.
            </p>
          </div>
          <div class="col-lg-2 col-md-4 col-sm-6">
            <h6 class="footer-title mb-4">Company</h6>
            <ul class="list-unstyled">
              <li class="mb-3">
                <a href="{{ route('how-it-works') }}" class="footer-link">How It Works</a>
              </li>
              <li class="mb-3">
                <a href="{{ route('contact') }}" class="footer-link">Contact Us</a>
              </li>
              <li class="mb-3">
                <a href="{{ route('faq') }}" class="footer-link">Help & FAQ</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-4 col-sm-6">
            <h6 class="footer-title mb-4">Pages</h6>
            <ul class="list-unstyled">
              <li class="mb-3">
                <a href="{{ route('vehicles.index') }}" class="footer-link">Browse Vehicles</a>
              </li>
              <li class="mb-3">
                <a href="{{ route('terms') }}" class="footer-link">Terms & Policies</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-bottom py-3">
      <div
        class="container d-flex flex-wrap justify-content-between flex-md-row flex-column text-center text-md-start">
        <div class="mb-2 mb-md-0">
          <span class="footer-text">©</span>
          <script>
            document.write(new Date().getFullYear());
          </script>
        </div>
      </div>
    </div>
  </footer>
  <!-- Footer: End -->

  <!-- Core JS -->
  @vite(['resources/assets/vendor/libs/jquery/jquery.js', 'resources/assets/vendor/libs/popper/popper.js', 'resources/assets/vendor/js/bootstrap.js', 'resources/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js', 'resources/assets/vendor/js/menu.js', 'resources/assets/js/main.js', 'resources/js/app.js'])

  @yield('scripts')
</body>

</html>
