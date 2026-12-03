<header>
  <nav class="navbar navbar-expand-lg sport-navbar py-2 mb-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark mb-0 py-0" href="{{ route('home') }}">
        <span class="d-inline-flex align-items-center justify-content-center text-white rounded-3"
          style="width: 42px; height: 42px; background-color: #FF6B35; border: 2.5px solid #111827; box-shadow: 2.5px 2.5px 0 #111827;">
          <i class="bi bi-trophy-fill fs-5"></i>
        </span>
        <div>
          <span class="fs-5 fw-black text-dark text-uppercase d-block lh-1">Court <span style="color: #FF6B35;">90</span></span>
          <small class="text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em;">VENUE SYSTEM</small>
        </div>
      </a>

      <button class="navbar-toggler border-2 border-dark p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav me-auto ms-lg-3 my-2 my-lg-0 gap-1 align-items-lg-center">
          <li class="nav-item">
            <a class="nav-link sport-nav-link fw-bold px-2 py-1 rounded-2 text-uppercase small text-dark {{ request()->routeIs('home') ? 'active' : '' }}"
               href="{{ route('home') }}">
              <i class="bi bi-house-door-fill me-1"></i> Beranda
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link sport-nav-link fw-bold px-2 py-1 rounded-2 text-uppercase small text-dark {{ request()->routeIs('lapangan.*') ? 'active' : '' }}"
               href="{{ route('lapangan.daftar') }}">
              <i class="bi bi-grid-1x2-fill me-1"></i> Lapangan
            </a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle sport-nav-link fw-bold px-2 py-1 rounded-2 text-uppercase small text-dark {{ request()->routeIs('rental.*') ? 'active' : '' }}"
               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-box-seam-fill me-1"></i> Rental Alat
            </a>
            <ul class="dropdown-menu border-2 border-dark shadow-sm mt-1">
              <li>
                <a class="dropdown-item fw-bold small text-uppercase {{ request()->routeIs('rental.index') ? 'active bg-warning text-dark' : '' }}"
                   href="{{ route('rental.index') }}">
                  <i class="bi bi-bag-check-fill me-1"></i> Katalog Master Alat
                </a>
              </li>
              <li>
                <a class="dropdown-item fw-bold small text-uppercase {{ request()->routeIs('rental.transaksi') ? 'active bg-warning text-dark' : '' }}"
                   href="{{ route('rental.transaksi') }}">
                  <i class="bi bi-receipt-cutoff me-1"></i> Transaksi Sewa
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link sport-nav-link fw-bold px-2 py-1 rounded-2 text-uppercase small text-dark {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}"
               href="{{ route('pelanggan.index') }}">
              <i class="bi bi-people-fill me-1"></i> Pelanggan
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link sport-nav-link fw-bold px-2 py-1 rounded-2 text-uppercase small text-dark {{ request()->routeIs('coaches.*') ? 'active' : '' }}"
               href="{{ route('coaches.index') }}">
              <i class="bi bi-person-workspace me-1"></i> Instruktur
            </a>
          </li>
        </ul>

        <div class="d-flex align-items-center gap-2 ms-lg-auto pt-2 pt-lg-0">
          @auth
            <div class="d-flex align-items-center gap-2 me-1">
              <span class="fw-bold text-dark small">Halo, {{ Auth::user()->name }}</span>
              <span class="badge text-uppercase fw-black px-2 py-1"
                    style="background-color: {{ Auth::user()->role === 'admin' ? '#ECA72C' : '#004E98' }};
                           color: {{ Auth::user()->role === 'admin' ? '#111827' : '#ffffff' }};
                           border: 1.5px solid #111827; box-shadow: 2px 2px 0 #111827;">
                {{ Auth::user()->role }}
              </span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-sm btn-danger fw-bold" style="border: 2px solid #111827; box-shadow: 2px 2px 0 #111827;">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
              </button>
            </form>
          @else
            <a href="{{ route('login') }}" class="btn btn-sm sport-btn-outline fw-bold">Login</a>
            <a href="{{ route('register') }}" class="btn btn-sm sport-btn-primary fw-bold text-white">Register</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>
</header>
