@extends('Layout.app')

@section('title', 'Court 90 - Sistem Manajemen Venue Olahraga')

@section('content')
<div class="container py-3 py-md-4">
  {{-- Hero Section --}}
  <div class="sport-static-card p-4 p-md-5 mb-5 position-relative overflow-hidden bg-white">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="badge sport-badge px-3 py-2 mb-3 fs-6" style="background-color: #ECA72C; color: #111827;">
          <i class="bi bi-lightning-charge-fill me-1"></i> RETRO ATHLETICS VENUE SYSTEM • SK 03
        </span>

        <h1 class="display-5 fw-black text-uppercase mb-3" style="color: #004E98; line-height: 1.1;">
          SISTEM MANAJEMEN <span class="px-2 text-white d-inline-block" style="background-color: #FF6B35; border: 2.5px solid #111827; box-shadow: 3px 3px 0 #111827;">VENUE OLAHRAGA</span> TERPADU
        </h1>

        <p class="fs-6 fw-medium text-dark opacity-75 mb-4">
          Platform terintegrasi untuk mengelola master data lapangan & area arena, katalog rental perlengkapan olahraga & transaksi sewa, keanggotaan pelanggan, serta direktori instruktur dan pelatih mitra Court 90.
        </p>

        <div class="d-flex flex-wrap gap-2">
          @auth
            <a href="{{ route('lapangan.daftar') }}" class="btn sport-btn-primary px-4 py-2">
              <i class="bi bi-grid-1x2-fill me-1"></i> Kelola Lapangan
            </a>
            <a href="{{ route('rental.index') }}" class="btn sport-btn-warning px-4 py-2">
              <i class="bi bi-box-seam-fill me-1"></i> Rental Alat
            </a>
            <a href="{{ route('pelanggan.index') }}" class="btn sport-btn-secondary px-4 py-2">
              <i class="bi bi-people-fill me-1"></i> Pelanggan
            </a>
            <a href="{{ route('coaches.index') }}" class="btn sport-btn-outline px-4 py-2 fs-6">
              <i class="bi bi-person-workspace me-1"></i> Instruktur
            </a>
          @else
            <a href="{{ route('login') }}" class="btn sport-btn-primary px-4 py-2 fs-6">
              <i class="bi bi-box-arrow-in-right me-1"></i> Login Sistem
            </a>
            <a href="{{ route('register') }}" class="btn sport-btn-outline px-4 py-2 fs-6">
              <i class="bi bi-person-plus-fill me-1"></i> Daftar Akun
            </a>
          @endauth
        </div>
      </div>

      <div class="col-lg-5">
        <div class="sport-static-card p-4 text-center" style="background-color: #ECA72C;">
          <div class="bg-white p-4 mb-3 rounded-3" style="border: 2.5px solid #111827; box-shadow: 3px 3px 0 #111827;">
            <i class="bi bi-trophy-fill display-2 mb-2 d-block" style="color: #FF6B35;"></i>
            <h2 class="fw-black text-dark mb-0 text-uppercase">COURT 90</h2>
            <p class="fw-bold text-muted small mb-0 text-uppercase">All-In-One Sports Venue Hub</p>
          </div>
          <div class="row g-2 fw-bold small">
            <div class="col-6">
              <div class="bg-white p-2 rounded-2" style="border: 2px solid #111827;">
                <i class="bi bi-grid-fill text-primary fs-4 d-block"></i>
                <span>4 MODUL OTONOM</span>
              </div>
            </div>
            <div class="col-6">
              <div class="bg-white p-2 rounded-2" style="border: 2px solid #111827;">
                <i class="bi bi-shield-lock-fill text-success fs-4 d-block"></i>
                <span>SANCTUM & RBAC</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- 4 Modul Terintegrasi --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-black text-uppercase mb-0">
      <i class="bi bi-layers-fill me-2" style="color: #FF6B35;"></i> Eksplorasi 4 Modul Utama
    </h2>
    <span class="badge sport-badge bg-white text-dark px-3 py-2">Studi Kasus 03</span>
  </div>

  <div class="row g-4">
    <div class="col-12 col-md-6 col-lg-3">
      <div class="sport-card p-4 h-100 d-flex flex-column justify-content-between">
        <div>
          <span class="badge sport-badge mb-3" style="background-color: #FF6B35; color: #fff;">Modul A</span>
          <h4 class="h5 fw-black text-uppercase mb-2">Lapangan & Area</h4>
          <p class="small text-dark opacity-75 mb-3">
            Pengelolaan master data lapangan olahraga, jenis rumput/lantai, tarif per jam, dan status ketersediaan fisik arena.
          </p>
        </div>
        <a href="{{ route('lapangan.daftar') }}" class="btn sport-btn-outline w-100 py-2">
          Buka Modul <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <div class="sport-card p-4 h-100 d-flex flex-column justify-content-between">
        <div>
          <span class="badge sport-badge mb-3" style="background-color: #ECA72C; color: #111827;">Modul B</span>
          <h4 class="h5 fw-black text-uppercase mb-2">Rental Alat Olahraga</h4>
          <p class="small text-dark opacity-75 mb-3">
            Katalog perlengkapan sewa (raket, bola, rompi, sepatu), manajemen stok realtime, serta transaksi penyewaan & pengembalian.
          </p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('rental.index') }}" class="btn sport-btn-outline flex-grow-1 py-2">
            Katalog
          </a>
          <a href="{{ route('rental.transaksi') }}" class="btn sport-btn-warning py-2 px-3">
            Sewa
          </a>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <div class="sport-card p-4 h-100 d-flex flex-column justify-content-between">
        <div>
          <span class="badge sport-badge mb-3" style="background-color: #004E98; color: #fff;">Modul C</span>
          <h4 class="h5 fw-black text-uppercase mb-2">Pelanggan & Member</h4>
          <p class="small text-dark opacity-75 mb-3">
            Database anggota venue (Bronze, Silver, Gold), kartu member resmi, serta endpoint REST API dengan Sanctum & Policy.
          </p>
        </div>
        <a href="{{ route('pelanggan.index') }}" class="btn sport-btn-outline w-100 py-2">
          Buka Modul <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <div class="sport-card p-4 h-100 d-flex flex-column justify-content-between">
        <div>
          <span class="badge sport-badge mb-3 bg-dark text-white">Modul D</span>
          <h4 class="h5 fw-black text-uppercase mb-2">Instruktur & Coach</h4>
          <p class="small text-dark opacity-75 mb-3">
            Direktori pelatih mitra venue, nomor lisensi resmi, keahlian cabang olahraga, pengalaman, dan tarif per sesi latihan.
          </p>
        </div>
        <a href="{{ route('coaches.index') }}" class="btn sport-btn-outline w-100 py-2">
          Buka Modul <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
