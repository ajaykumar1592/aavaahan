@extends('layouts.guest')

@section('title', 'Contact Us')

@section('content')
  <!-- Hero Section -->
  <section class="py-5 bg-primary text-white text-center">
    <div class="container py-4">
      <h1 class="display-4 fw-bold">Get in Touch</h1>
      <p class="lead opacity-75">We're here to help you solve any issues or answer your questions.</p>
    </div>
  </section>

  <div class="container py-5 mt-n5">
    <div class="row g-4">
      <!-- Contact Information -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4">
            <h4 class="fw-bold mb-4">Contact Information</h4>

            <div class="d-flex mb-4">
              <div class="bg-primary-light rounded-3 p-3 text-primary me-3">
                <i class="bx bx-envelope fs-4"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1">Email Us</h6>
                <p class="text-muted mb-0">support@aavahan.com</p>
                <p class="text-muted small">info@aavahan.com</p>
              </div>
            </div>

            <div class="d-flex mb-4">
              <div class="bg-primary-light rounded-3 p-3 text-primary me-3">
                <i class="bx bx-phone-call fs-4"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1">Call Us</h6>
                <p class="text-muted mb-0">+91 1800-AAVAHAN</p>
                <p class="text-muted small">Monday - Friday, 9am - 6pm</p>
              </div>
            </div>

            <div class="d-flex mb-4">
              <div class="bg-primary-light rounded-3 p-3 text-primary me-3">
                <i class="bx bx-map fs-4"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1">Our Office</h6>
                <p class="text-muted mb-0">Cyber City, Phase 2, Gurgaon</p>
                <p class="text-muted small">Haryana, India - 122002</p>
              </div>
            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Follow Us</h5>
            <div class="d-flex gap-2">
              <a href="#" class="btn btn-icon btn-outline-primary rounded-circle"><i
                  class="bx bxl-facebook"></i></a>
              <a href="#" class="btn btn-icon btn-outline-primary rounded-circle"><i class="bx bxl-twitter"></i></a>
              <a href="#" class="btn btn-icon btn-outline-primary rounded-circle"><i
                  class="bx bxl-instagram"></i></a>
              <a href="#" class="btn btn-icon btn-outline-primary rounded-circle"><i
                  class="bx bxl-linkedin"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4 p-md-5">
            @if (session('success'))
              <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4" role="alert">
                <div class="d-flex align-items-center">
                  <i class="bx bx-check-circle fs-3 me-2"></i>
                  <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            <h4 class="fw-bold mb-4">Send us a Message</h4>
            <form action="{{ route('contact.submit') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    placeholder="John Doe" value="{{ old('name') }}">
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email Address</label>
                  <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    placeholder="john@example.com" value="{{ old('email') }}">
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label">Subject</label>
                  <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                    placeholder="How can we help?" value="{{ old('subject') }}">
                  @error('subject')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label">I am a...</label>
                  <select name="user_type" class="form-select @error('user_type') is-invalid @enderror">
                    <option value="renter">Renter</option>
                    <option value="owner">Vehicle Owner</option>
                    <option value="potential_owner">Potential Owner</option>
                    <option value="general">General Inquiry</option>
                  </select>
                  @error('user_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-12">
                  <label class="form-label">Message</label>
                  <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5"
                    placeholder="Your message here...">{{ old('message') }}</textarea>
                  @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-12">
                  <label class="form-label">Attachment (Optional)</label>
                  <input type="file" name="attachment" class="form-control">
                  <small class="text-muted">Screenshots or documents relevant to your issue.</small>
                </div>
                <div class="col-12 mt-4 text-end">
                  <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5">Send Message</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Live Chat & FAQ CTA -->
    <div class="row mt-5 g-4 text-center">
      <div class="col-md-6">
        <div class="card border-0 bg-light rounded-4 shadow-none">
          <div class="card-body p-4">
            <i class="bx bx-chat display-4 text-primary mb-3"></i>
            <h5 class="fw-bold">Prefer Live Chat?</h5>
            <p class="text-muted">Our support agent will be with you in less than 2 minutes during business hours.</p>
            <button class="btn btn-primary rounded-pill px-4">Start Chat</button>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card border-0 bg-light rounded-4 shadow-none">
          <div class="card-body p-4">
            <i class="bx bx-book-open display-4 text-primary mb-3"></i>
            <h5 class="fw-bold">Search our FAQ</h5>
            <p class="text-muted">Over 80% of questions are already answered in our comprehensive help center.</p>
            <a href="{{ route('faq') }}" class="btn btn-outline-primary rounded-pill px-4">Visit FAQ</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <style>
    .bg-primary-light {
      background-color: rgba(105, 108, 255, 0.1);
    }

    .mt-n5 {
      margin-top: -3rem !important;
    }
  </style>
@endsection
