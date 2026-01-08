@extends('layouts.guest')

@section('title', 'Frequently Asked Questions')

@section('content')
  <!-- Hero Section with Search -->
  <section class="py-5 bg-primary text-white text-center">
    <div class="container py-4">
      <h1 class="display-4 fw-bold mb-4">How can we help?</h1>
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
          <div class="input-group input-group-lg shadow rounded-pill overflow-hidden">
            <span class="input-group-text bg-white border-0"><i class="bx bx-search fs-3 text-muted"></i></span>
            <input type="text" id="faqSearch" class="form-control border-0 px-2" placeholder="Search for answers...">
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="container py-5">
    <div class="row g-5">
      <!-- Sidebar Navigation -->
      <div class="col-lg-3 d-none d-lg-block">
        <div class="sticky-top" style="top: 2rem;">
          <h5 class="fw-bold mb-4">Categories</h5>
          <div class="list-group list-group-flush shadow-sm rounded-4 overflow-hidden border">
            <a href="#booking"
              class="list-group-item list-group-item-action py-3 border-0 active d-flex justify-content-between align-items-center">
              Booking & Reservations <i class="bx bx-chevron-right"></i>
            </a>
            <a href="#payments"
              class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
              Payments & Refunds <i class="bx bx-chevron-right"></i>
            </a>
            <a href="#owners"
              class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
              Vehicle Owners <i class="bx bx-chevron-right"></i>
            </a>
            <a href="#safety"
              class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
              Safety & Security <i class="bx bx-chevron-right"></i>
            </a>
            <a href="#account"
              class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
              Account & Profile <i class="bx bx-chevron-right"></i>
            </a>
          </div>

          <div class="card bg-light border-0 mt-4 rounded-4">
            <div class="card-body p-4">
              <h6 class="fw-bold mb-2">Still have questions?</h6>
              <p class="small text-muted mb-3">Can't find what you're looking for?</p>
              <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-sm rounded-pill w-100">Contact
                Support</a>
            </div>
          </div>
        </div>
      </div>

      <!-- FAQ Accordions -->
      <div class="col-lg-9">
        <!-- Booking -->
        <section id="booking" class="faq-section mb-5">
          <h3 class="fw-bold mb-4"><i class="bx bx-calendar me-2 text-primary"></i>Booking & Reservations</h3>
          <div class="accordion accordion-flush shadow-sm rounded-4 border overflow-hidden" id="accordionBooking">
            <div class="accordion-item faq-item" data-keywords="how to book reserve vehicle steps">
              <h2 class="accordion-header">
                <button class="accordion-button py-4 fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#b1">
                  How do I book a vehicle on Aavahan?
                </button>
              </h2>
              <div id="b1" class="accordion-collapse collapse show" data-bs-parent="#accordionBooking">
                <div class="accordion-body text-muted py-4">
                  Simply search for your desired location and dates, browse the available vehicles, select your favorite,
                  choose any add-ons, and complete the secure payment. You'll receive instant confirmation and a digital
                  pickup pass.
                </div>
              </div>
            </div>
            <div class="accordion-item faq-item" data-keywords="cancel booking refund policy time">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed py-4 fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#b2">
                  What is the cancellation policy?
                </button>
              </h2>
              <div id="b2" class="accordion-collapse collapse" data-bs-parent="#accordionBooking">
                <div class="accordion-body text-muted py-4">
                  Free cancellation is available up to 24 hours before the trip starts. For cancellations within 24 hours,
                  a fee may apply. Full details are available in our <a href="{{ route('terms') }}">Cancellation
                    Policy</a>.
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Payments -->
        <section id="payments" class="faq-section mb-5">
          <h3 class="fw-bold mb-4"><i class="bx bx-credit-card me-2 text-primary"></i>Payments & Refunds</h3>
          <div class="accordion accordion-flush shadow-sm rounded-4 border overflow-hidden" id="accordionPayments">
            <div class="accordion-item faq-item" data-keywords="payment methods card upi net banking secure">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed py-4 fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#p1">
                  Which payment methods are accepted?
                </button>
              </h2>
              <div id="p1" class="accordion-collapse collapse" data-bs-parent="#accordionPayments">
                <div class="accordion-body text-muted py-4">
                  We accept all major Credit/Debit cards (Visa, Mastercard, RuPay), UPI (Google Pay, PhonePe, Paytm), and
                  Net Banking from all leading Indian banks.
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Vehicle Owners -->
        <section id="owners" class="faq-section mb-5">
          <h3 class="fw-bold mb-4"><i class="bx bx-car me-2 text-primary"></i>Vehicle Owners</h3>
          <div class="accordion accordion-flush shadow-sm rounded-4 border overflow-hidden" id="accordionOwners">
            <div class="accordion-item faq-item" data-keywords="list vehicle earn money registration steps">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed py-4 fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#o1">
                  How much can I earn by listing my car?
                </button>
              </h2>
              <div id="o1" class="accordion-collapse collapse" data-bs-parent="#accordionOwners">
                <div class="accordion-body text-muted py-4">
                  Your earnings depend on your vehicle's demand, location, and the daily rate you set. On average, active
                  owners earn between ₹15,000 to ₹45,000 per month per vehicle.
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>

  <!-- Schema.org Markup -->
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [{
    "@type": "Question",
    "name": "How do I book a vehicle on Aavahan?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Simply search for your desired location and dates, browse the available vehicles, select your favorite, choose any add-ons, and complete the secure payment."
    }
  }, {
    "@type": "Question",
    "name": "What is the cancellation policy?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Free cancellation is available up to 24 hours before the trip starts. For cancellations within 24 hours, a fee may apply."
    }
  }]
}
</script>

  <script>
    document.getElementById('faqSearch').addEventListener('keyup', function() {
      let filter = this.value.toLowerCase();
      let faqItems = document.querySelectorAll('.faq-item');
      let faqSections = document.querySelectorAll('.faq-section');

      faqItems.forEach(item => {
        let text = item.textContent.toLowerCase();
        let keywords = item.getAttribute('data-keywords') || '';
        if (text.includes(filter) || keywords.toLowerCase().includes(filter)) {
          item.style.display = "";
        } else {
          item.style.display = "none";
        }
      });

      // Hide empty sections
      faqSections.forEach(section => {
        let visibleItems = section.querySelectorAll('.faq-item[style=""]');
        if (visibleItems.length === 0 && filter !== '') {
          section.style.display = "none";
        } else {
          section.style.display = "";
        }
      });
    });
  </script>

  <style>
    .accordion-button:not(.collapsed) {
      background-color: var(--bs-primary-light);
      color: var(--bs-primary);
    }

    .accordion-button:focus {
      box-shadow: none;
    }

    .faq-item {
      transition: all 0.2s ease;
    }

    .list-group-item.active {
      background-color: var(--bs-primary);
      border-color: var(--bs-primary);
    }
  </style>
@endsection
