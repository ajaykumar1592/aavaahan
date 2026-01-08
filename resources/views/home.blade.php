@extends('layouts.guest')

@section('title', 'Rent, Drive, Explore | Aavahan')

@section('styles')
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --glass-bg: rgba(255, 255, 255, 0.8);
      --glass-border: rgba(255, 255, 255, 0.2);
      --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      --hover-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
      --transition-speed: 0.4s;
    }

    body {
      overflow-x: hidden;
    }

    /* Hero Parallax Section */
    .hero-parallax {
      position: relative;
      height: 90vh;
      min-height: 600px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('assets/img/hero/hero-bg-new.png') }}');
      background-attachment: fixed;
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
      color: white;
      text-align: center;
    }

    .hero-content h1 {
      font-size: 4.5rem;
      font-weight: 800;
      text-shadow: 2px 4px 10px rgba(0, 0, 0, 0.3);
      letter-spacing: -1px;
    }

    .hero-content p {
      font-size: 1.5rem;
      font-weight: 300;
      max-width: 800px;
      margin: 0 auto 2rem;
    }

    /* Glassmorphism Search Card */
    .search-wrapper {
      margin-top: -100px;
      position: relative;
      z-index: 10;
    }

    .glass-card {
      background: var(--glass-bg);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid var(--glass-border);
      border-radius: 24px;
      padding: 2.5rem;
      box-shadow: var(--card-shadow);
      transition: transform var(--transition-speed), box-shadow var(--transition-speed);
    }

    .glass-card:hover {
      box-shadow: var(--hover-shadow);
    }

    /* Vehicle Cards */
    .vehicle-card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
      background: #fff;
    }

    .vehicle-card:hover {
      transform: translateY(-15px) scale(1.02);
      box-shadow: var(--hover-shadow);
    }

    .vehicle-img-wrapper {
      position: relative;
      overflow: hidden;
      height: 250px;
    }

    .vehicle-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.8s ease;
    }

    .vehicle-card:hover img {
      transform: scale(1.15);
    }

    .price-tag {
      position: absolute;
      bottom: 20px;
      right: 20px;
      background: var(--primary-gradient);
      color: white;
      padding: 8px 15px;
      border-radius: 50px;
      font-weight: 600;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    /* Benefits & How it works Icons */
    .icon-box {
      width: 80px;
      height: 80px;
      background: var(--primary-gradient);
      border-radius: 50% 50% 50% 0;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      transition: transform var(--transition-speed), border-radius var(--transition-speed);
    }

    .icon-box i {
      font-size: 2.5rem;
      color: #fff;
    }

    .benefit-col:hover .icon-box {
      transform: rotate(-10deg) scale(1.1);
      border-radius: 50%;
    }

    /* Custom Buttons */
    .btn-gradient {
      background: var(--primary-gradient);
      color: white;
      border: none;
      padding: 12px 30px;
      border-radius: 50px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-gradient:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
      color: white;
    }

    /* Animations */
    [data-aos] {
      pointer-events: none;
    }

    .aos-animate {
      pointer-events: auto;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .hero-content h1 {
        font-size: 2.5rem;
      }

      .hero-content p {
        font-size: 1.1rem;
      }

      .hero-parallax {
        background-attachment: scroll;
      }
    }
  </style>
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
@endsection

@section('content')
  <!-- Hero Section with Parallax -->
  <section class="hero-parallax">
    <div class="container hero-content">
      <h1 data-aos="fade-down" data-aos-duration="1000">Experience Luxury <br> on Every Mile</h1>
      <p data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
        Premium car rentals for those who demand more than just a ride. Discover the perfect companion for your next
        journey.
      </p>
      <div data-aos="zoom-in" data-aos-delay="600">
        <a href="#featured-vehicles" class="btn-gradient btn-lg">Explore Vehicles</a>
      </div>
    </div>
  </section>

  <!-- Floating Search Section -->
  <div class="container search-wrapper">
    <div class="glass-card" data-aos="fade-up" data-aos-duration="800">
      <form action="{{ route('vehicles.index') }}" method="GET" id="mainSearchForm">
        <div class="row g-4 align-items-end">
          <div class="col-lg-4">
            <label class="form-label fw-bold text-dark">Where to?</label>
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0"><i class="bx bx-map text-primary"></i></span>
              <input type="text" name="location" id="locationInput" class="form-control border-start-0"
                placeholder="Enter city or airport" required>
            </div>
          </div>
          <div class="col-lg-3">
            <label class="form-label fw-bold text-dark">Travel Dates</label>
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0"><i class="bx bx-calendar text-primary"></i></span>
              <input type="text" name="dates" id="datePicker" class="form-control border-start-0"
                placeholder="Select range" required>
            </div>
          </div>
          <div class="col-lg-3">
            <label class="form-label fw-bold text-dark">Vehicle Category</label>
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0"><i class="bx bx-car text-primary"></i></span>
              <select name="type" class="form-select border-start-0">
                <option value="">All Types</option>
                <option value="sedan">Sedan</option>
                <option value="suv">SUV</option>
                <option value="luxury">Luxury Elite</option>
                <option value="bike">Performance Bikes</option>
              </select>
            </div>
          </div>
          <div class="col-lg-2 d-grid">
            <button type="submit" class="btn-gradient btn-lg">Find Car</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Featured Vehicles Section -->
  <section id="featured-vehicles" class="section-py bg-light pb-5 mt-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-right">
        <div>
          <h2 class="display-5 fw-bold mb-2">Our Premium Fleet</h2>
          <p class="text-muted lead">Meticulously maintained vehicles for your ultimate comfort.</p>
        </div>
        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary rounded-pill px-4">See More</a>
      </div>

      <div class="row g-4">
        @php
          // Sample vehicles for showcase if database is empty
          $demoVehicles = [
              (object) [
                  'id' => 1,
                  'title' => 'Mercedes-Benz EQS',
                  'type' => 'Luxury',
                  'location' => 'Lower Manhattan, NY',
                  'daily_rate' => 12500,
                  'rating' => 5,
                  'thumbnail_url' => asset('assets/img/vehicles/electric-sedan.png'),
              ],
              (object) [
                  'id' => 2,
                  'title' => 'Alfa Romeo Spider',
                  'type' => 'Classic',
                  'location' => 'Amalfi Coast, Italy',
                  'daily_rate' => 8500,
                  'rating' => 4,
                  'thumbnail_url' => asset('assets/img/vehicles/classic-convertible.png'),
              ],
              (object) [
                  'id' => 3,
                  'title' => 'BMW X7 M50i',
                  'type' => 'SUV',
                  'location' => 'Beverly Hills, CA',
                  'daily_rate' => 15000,
                  'rating' => 5,
                  'thumbnail_url' => asset('assets/img/hero/hero-bg-new.png'),
              ],
          ];
          $displayVehicles = !empty($featuredVehicles) ? $featuredVehicles->take(3) : $demoVehicles;
        @endphp

        @foreach ($displayVehicles as $vehicle)
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 200 }}">
            <div class="card h-100 vehicle-card shadow-sm">
              <div class="vehicle-img-wrapper">
                <img src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->title }}">
                <div class="price-tag">₹{{ number_format((float) $vehicle->daily_rate) }} <small>/day</small></div>
              </div>
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h5 class="card-title fw-bold mb-0 text-truncate">{{ $vehicle->title }}</h5>
                  <span class="badge bg-label-primary rounded-pill">{{ strtoupper($vehicle->type) }}</span>
                </div>
                <p class="text-muted small mb-3"><i class="bx bx-map me-1"></i>{{ $vehicle->location }}</p>
                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                  <div class="text-warning">
                    @for ($i = 0; $i < 5; $i++)
                      <i class="bx {{ $i < ($vehicle->rating ?? 5) ? 'bxs-star' : 'bx-star' }}"></i>
                    @endfor
                    <small class="text-muted ms-1">(120+ reviews)</small>
                  </div>
                  <a href="{{ route('vehicles.show', $vehicle->id) }}"
                    class="btn btn-sm btn-label-primary rounded-circle">
                    <i class="bx bx-chevron-right fs-4"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Benefits Section -->
  <section class="section-py bg-body py-5 overflow-hidden">
    <div class="container py-5">
      <div class="text-center mb-5" data-aos="fade-up">
        <h6 class="text-primary text-uppercase fw-bold ls-1 mb-2">Why Choose Aavahan</h6>
        <h2 class="display-5 fw-bold">Uncompromising Quality</h2>
      </div>
      <div class="row g-5">
        <div class="col-md-3 text-center benefit-col" data-aos="zoom-in" data-aos-delay="0">
          <div class="icon-box shadow-lg"><i class="bx bx-crown"></i></div>
          <h5 class="fw-bold mt-3">Elite Selection</h5>
          <p class="text-muted">Access top-tier premium vehicles curated for discerning clients.</p>
        </div>
        <div class="col-md-3 text-center benefit-col" data-aos="zoom-in" data-aos-delay="100">
          <div class="icon-box shadow-lg"><i class="bx bx-lock-alt"></i></div>
          <h5 class="fw-bold mt-3">Priority Safety</h5>
          <p class="text-muted">Advanced GPS tracking and 24/7 concierge support on Every trip.</p>
        </div>
        <div class="col-md-3 text-center benefit-col" data-aos="zoom-in" data-aos-delay="200">
          <div class="icon-box shadow-lg"><i class="bx bx-bolt-circle"></i></div>
          <h5 class="fw-bold mt-3">Instant Approval</h5>
          <p class="text-muted">Book and get confirmed within minutes through our automated system.</p>
        </div>
        <div class="col-md-3 text-center benefit-col" data-aos="zoom-in" data-aos-delay="300">
          <div class="icon-box shadow-lg"><i class="bx bx-diamond"></i></div>
          <h5 class="fw-bold mt-3">Clean & Mapped</h5>
          <p class="text-muted">Professionally detailed vehicles delivered in showroom condition.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Parallax CTA Section -->
  <section class="cta-parallax py-5 overflow-hidden" style="background: var(--primary-gradient);">
    <div class="container py-5 text-center text-white">
      <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="zoom-out-up">
          <h2 class="display-4 fw-bold text-white mb-4">Start Your Elite Journey Now</h2>
          <p class="lead text-white-50 mb-5">Whether it's a coastal drive or a business trip, do it in style. Join
            Aavahan's exclusive community of luxury travelers today.</p>
          <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill px-5 shadow">Join Now</a>
            <a href="{{ route('vehicles.index') }}" class="btn btn-outline-light btn-lg rounded-pill px-5">Browse
              Fleet</a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('scripts')
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize AOS
      AOS.init({
        duration: 1000,
        once: true,
        offset: 120
      });

      // Initialize Flatpickr for Date Range
      if (typeof flatpickr !== 'undefined') {
        flatpickr("#datePicker", {
          mode: "range",
          minDate: "today",
          dateFormat: "Y-m-d",
          theme: "material_blue"
        });
      }

      // Parallax Effect for Hero
      window.addEventListener('scroll', function() {
        const scroll = window.pageYOffset;
        const hero = document.querySelector('.hero-parallax');
        hero.style.backgroundPositionY = (scroll * 0.5) + 'px';
      });

      // Form validation
      const searchForm = document.getElementById('mainSearchForm');
      if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
          const location = document.getElementById('locationInput').value;
          const dates = document.getElementById('datePicker').value;
          if (!location || !dates) {
            e.preventDefault();
            // Using a nice toast or alert would be better here
            alert('Please select location and travel dates.');
          }
        });
      }
    });
  </script>
@endsection
