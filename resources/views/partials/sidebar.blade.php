<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ url('/') }}" class="app-brand-link">
      <span class="app-brand-text demo menu-text fw-bolder ms-2">Aavahan</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">

    @auth
      <!-- Dashboard -->
      <li class="menu-item {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
        <a href="{{ Auth::user()->hasRole('admin') ? route('admin.dashboard') : (Auth::user()->hasRole('owner') ? route('owner.dashboard') : route('renter.dashboard')) }}"
          class="menu-link">
          <i class="menu-icon tf-icons bx bx-home-circle"></i>
          <div data-i18n="Analytics">Dashboard</div>
        </a>
      </li>

      <!-- Role Based Menus -->
      @if (Auth::user()->hasRole('admin'))
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Admin</span></li>
        <li class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
          <a href="{{ route('admin.users.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Users">Users</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}">
          <a href="{{ route('admin.vehicles.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-car"></i>
            <div data-i18n="Vehicles">Vehicles</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
          <a href="{{ route('admin.bookings.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-calendar"></i>
            <div data-i18n="Bookings">Bookings</div>
          </a>
        </li>
      @elseif(Auth::user()->hasRole('owner'))
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Owner</span></li>
        <li class="menu-item {{ request()->routeIs('owner.vehicles.*') ? 'active' : '' }}">
          <a href="{{ route('owner.vehicles.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-car"></i>
            <div data-i18n="My Vehicles">My Vehicles</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('owner.bookings.*') ? 'active' : '' }}">
          <a href="{{ route('owner.bookings.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-calendar"></i>
            <div data-i18n="Bookings">Bookings</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('owner.drivers.*') ? 'active' : '' }}">
          <a href="{{ route('owner.drivers.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-id-card"></i>
            <div data-i18n="Drivers">Drivers</div>
          </a>
        </li>
      @elseif(Auth::user()->hasRole('renter'))
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Renter</span></li>
        <li class="menu-item {{ request()->routeIs('renter.vehicles.*') ? 'active' : '' }}">
          <a href="{{ route('renter.vehicles.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-search"></i>
            <div data-i18n="Search Vehicles">Search Vehicles</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('renter.bookings.*') ? 'active' : '' }}">
          <a href="{{ route('renter.bookings.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-calendar"></i>
            <div data-i18n="My Bookings">My Bookings</div>
          </a>
        </li>
      @endif
    @else
      <!-- Guest -->
      <li class="menu-item {{ request()->is('login') ? 'active' : '' }}">
        <a href="{{ route('login') }}" class="menu-link">
          <i class="menu-icon tf-icons bx bx-log-in"></i>
          <div data-i18n="Login">Login</div>
        </a>
      </li>
      <li class="menu-item {{ request()->is('register') ? 'active' : '' }}">
        <a href="{{ route('register') }}" class="menu-link">
          <i class="menu-icon tf-icons bx bx-user-plus"></i>
          <div data-i18n="Register">Register</div>
        </a>
      </li>
    @endauth

  </ul>
</aside>
