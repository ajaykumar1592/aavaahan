<nav class="navbar navbar-light bg-light navbar-bottom fixed-bottom d-lg-none d-md-none border-top pb-2 pt-2">
  <div class="container-fluid d-flex justify-content-around">
    <a href="{{ url('/') }}"
      class="text-decoration-none text-center {{ request()->is('/') ? 'text-primary' : 'text-secondary' }}">
      <i class="bx bx-home bx-sm d-block mb-1"></i>
      <span class="small">Home</span>
    </a>
    <a href="{{ route('renter.vehicles.index') }}"
      class="text-decoration-none text-center {{ request()->routeIs('renter.vehicles.*') ? 'text-primary' : 'text-secondary' }}">
      <i class="bx bx-search bx-sm d-block mb-1"></i>
      <span class="small">Search</span>
    </a>
    <a href="{{ route('renter.bookings.index') }}"
      class="text-decoration-none text-center {{ request()->routeIs('renter.bookings.*') ? 'text-primary' : 'text-secondary' }}">
      <i class="bx bx-calendar bx-sm d-block mb-1"></i>
      <span class="small">Bookings</span>
    </a>
    <a href="{{ route('profile.edit') }}"
      class="text-decoration-none text-center {{ request()->routeIs('profile.*') ? 'text-primary' : 'text-secondary' }}">
      <i class="bx bx-user bx-sm d-block mb-1"></i>
      <span class="small">Profile</span>
    </a>
  </div>
</nav>

<style>
  body {
    padding-bottom: 70px;
    /* Prevent content from being hidden behind bottom nav */
  }
</style>
