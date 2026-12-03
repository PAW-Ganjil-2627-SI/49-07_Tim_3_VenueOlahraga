@extends('Layout.app')

@section('title', 'Court 90 - Transaksi Sewa Alat')

@section('content')
<div class="container">
    @if (session('error'))
        <div class="alert alert-danger border-2 border-dark fw-bold mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if (session('status') === 'success')
        <div class="alert alert-success border-2 border-dark fw-bold mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>Transaksi sewa berhasil ditambahkan!
        </div>
    @elseif (session('status') === 'completed')
        <div class="alert alert-success border-2 border-dark fw-bold mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>Transaksi sewa berhasil diselesaikan!
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-2 border-dark fw-bold mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-black text-dark text-uppercase mb-1">
                Transaksi Sewa Alat Olahraga
            </h1>
            <p class="fw-medium small mb-0 text-dark opacity-75">
                Kelola Pemesanan & Pengembalian Perlengkapan Olahraga
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('rental.index') }}" class="btn sport-btn-outline px-3 py-2 fw-bold">
                <i class="bi bi-box-seam me-1"></i> Katalog Alat
            </a>
            <button class="btn sport-btn-primary px-3 py-2 fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahSewa">
                <i class="bi bi-plus-square-fill me-1"></i> Buat Sewa Baru
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('rental.transaksi') }}" class="sport-static-card p-3 mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text fw-bold border-2 border-dark bg-light">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text"
                           name="search"
                           class="form-control sport-input"
                           placeholder="CARI NAMA / NO TELP PENYEWA..."
                           value="{{ $filter_search }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="input-group">
                    <label class="input-group-text fw-bold border-2 border-dark bg-light" for="filterStatus">
                        <i class="bi bi-funnel-fill me-1"></i>STATUS
                    </label>
                    <select class="form-select sport-input fw-bold"
                            id="filterStatus"
                            name="status"
                            onchange="this.form.submit()">
                        <option value="all" {{ $filter_status === 'all' ? 'selected' : '' }}>SEMUA STATUS</option>
                        <option value="ACTIVE" {{ $filter_status === 'ACTIVE' ? 'selected' : '' }}>ACTIVE (BERLANGSUNG)</option>
                        <option value="COMPLETED" {{ $filter_status === 'COMPLETED' ? 'selected' : '' }}>COMPLETED (SELESAI)</option>
                        <option value="CANCELLED" {{ $filter_status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED (BATAL)</option>
                    </select>
                </div>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn sport-btn-warning w-100 fw-bold py-2">
                    <i class="bi bi-filter"></i> FILTER
                </button>
            </div>
        </div>
    </form>

    <!-- List Transaksi Table -->
    <div class="sport-static-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-sport align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3 py-3">ID SEWA</th>
                        <th class="py-3">PENYEWA</th>
                        <th class="py-3">WAKTU SEWA</th>
                        <th class="py-3">DURASI</th>
                        <th class="py-3">TOTAL</th>
                        <th class="py-3">STATUS</th>
                        <th class="py-3 text-end pe-3">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rentals as $rent)
                        <tr>
                            <td class="ps-3 fw-black font-monospace">
                                #TRX-{{ str_pad($rent->id, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $rent->renter_name }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-telephone"></i> {{ $rent->renter_phone }}
                                </small>
                            </td>
                            <td class="fw-medium">
                                {{ date('d M Y, H:i', strtotime($rent->start_time)) }} WIB
                            </td>
                            <td class="fw-bold">{{ $rent->duration_hours }} Jam/Hari</td>
                            <td class="fw-black text-danger">
                                Rp {{ number_format($rent->total_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($rent->status === 'ACTIVE')
                                    <span class="badge sport-badge bg-warning text-dark">ACTIVE</span>
                                @elseif ($rent->status === 'COMPLETED')
                                    <span class="badge sport-badge bg-success text-white">COMPLETED</span>
                                @else
                                    <span class="badge sport-badge bg-danger text-white">CANCELLED</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                @if ($rent->status === 'ACTIVE')
                                    <button type="button"
                                            class="btn btn-sm sport-btn-primary fw-bold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalSelesai{{ $rent->id }}">
                                        <i class="bi bi-check-circle-fill"></i> SELESAI
                                    </button>
                                @else
                                    <span class="badge bg-secondary text-white">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 fw-bold text-muted">
                                Belum ada data transaksi sewa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Selesaikan Pesanan -->
@foreach ($rentals as $rent)
    @if ($rent->status === 'ACTIVE')
        <div class="modal fade sport-modal" id="modalSelesai{{ $rent->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-bottom border-dark border-3 bg-warning">
                        <h5 class="modal-title fw-black text-dark">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>KONFIRMASI PESANAN
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body text-center p-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mt-3">Selesaikan Pesanan?</h5>
                        <p class="text-muted mb-2">Apakah kamu yakin ingin menyelesaikan transaksi ini?</p>
                        <div class="fw-bold font-monospace">#TRX-{{ str_pad($rent->id, 4, '0', STR_PAD_LEFT) }}</div>
                        <small class="text-muted">Stok barang akan dikembalikan setelah transaksi selesai.</small>
                    </div>

                    <div class="modal-footer border-top border-dark border-3 justify-content-between">
                        <button type="button" class="btn sport-btn-outline" data-bs-dismiss="modal">BATAL</button>
                        <form action="{{ route('rental.transaksi.status') }}" method="POST">
                            @csrf
                            <input type="hidden" name="rental_id" value="{{ $rent->id }}">
                            <input type="hidden" name="action" value="complete">
                            <button type="submit" class="btn sport-btn-primary fw-bold">
                                <i class="bi bi-check-circle-fill me-1"></i> YA, SELESAIKAN
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<!-- Modal Form Tambah Sewa -->
<div class="modal fade sport-modal" id="modalTambahSewa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom border-dark border-3 bg-warning">
                <h4 class="modal-title fw-black text-dark">
                    <i class="bi bi-plus-circle-fill me-2"></i>TRANSAKSI SEWA BARU
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('rental.transaksi.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">NAMA PENYEWA</label>
                            <input type="text" name="renter_name" class="form-control sport-input" placeholder="Contoh: Budi Santoso" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">NO. TELEPON / WA</label>
                            <input type="text" name="renter_phone" class="form-control sport-input" placeholder="Contoh: 08123456789" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold small text-uppercase">PILIH ALAT OLAHRAGA</label>
                            <select name="equipment_id" class="form-select sport-input fw-bold" required>
                                <option value="" disabled selected>-- PILIH BARANG --</option>
                                @foreach ($equipments as $eq)
                                    <option value="{{ $eq->id }}">
                                        {{ $eq->name }} (Stok: {{ $eq->stock }}) - Rp {{ number_format($eq->rental_rate, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase">DURASI</label>
                            <input type="number" name="duration_hours" class="form-control sport-input" min="1" value="1" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">WAKTU MULAI SEWA</label>
                            <input type="datetime-local" name="start_time" class="form-control sport-input" value="{{ date('Y-m-d\TH:i') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">JUMLAH BARANG (QTY)</label>
                            <input type="number" name="quantity" class="form-control sport-input" min="1" value="1" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top border-dark border-3 justify-content-between">
                    <button type="button" class="btn sport-btn-outline" data-bs-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn sport-btn-primary px-4">
                        <i class="bi bi-save-fill me-1"></i> PROSES SEWA
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
