@extends('Layout.app')

@section('title', 'Court 90 - Rental Alat Olahraga')

@section('content')
@php
    $user = Auth::user();
    $isAdmin = $user && $user->role === 'admin';
@endphp

<div class="container">
    <!-- ALERT STATUS -->
    @if (session('status') === 'success' || request('status') === 'success')
        <div class="alert alert-success border-2 border-dark fw-bold mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            BERHASIL! DATA BARANG BARU TELAH DISIMPAN.
        </div>
    @elseif (session('status') === 'success_edit' || request('status') === 'success_edit')
        <div class="alert alert-warning border-2 border-dark fw-bold mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            BERHASIL! DATA BARANG TELAH DIPERBARUI.
        </div>
    @elseif (session('status') === 'success_delete' || request('status') === 'success_delete')
        <div class="alert alert-danger border-2 border-dark fw-bold mb-4">
            <i class="bi bi-trash-fill me-2"></i>
            BERHASIL! DATA BARANG TELAH DIHAPUS.
        </div>
    @elseif (session('status') === 'error' || request('status') === 'error')
        <div class="alert alert-danger border-2 border-dark fw-bold mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            GAGAL: {{ session('message') ?? request('message') ?? 'Terjadi kesalahan.' }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-2 border-dark mb-4">
            <strong>GAGAL MENYIMPAN DATA:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- HEADER KATALOG -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-black text-dark text-uppercase mb-1">
                Parade Perlengkapan Olahraga
            </h1>
            <p class="fw-medium small mb-0 text-dark opacity-75">
                Katalog Master Data Rental Alat, Sepatu & Pakaian Olahraga
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('rental.transaksi') }}" class="btn sport-btn-warning px-3 py-2 fw-bold">
                <i class="bi bi-receipt-cutoff me-1"></i> Transaksi Sewa
            </a>
            <button class="btn sport-btn-primary px-3 py-2 fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahAlat">
                <i class="bi bi-plus-square-fill me-1"></i> Tambah Barang
            </button>
        </div>
    </div>

    <!-- FILTER -->
    <form method="GET" action="{{ route('rental.index') }}" class="sport-static-card p-3 mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text fw-bold border-2 border-dark bg-light">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text"
                           name="search"
                           class="form-control sport-input"
                           placeholder="CARI NAMA BARANG..."
                           value="{{ $filter_search ?? '' }}"
                           onchange="this.form.submit()">
                </div>
            </div>

            <div class="col-md-4">
                <div class="input-group">
                    <label class="input-group-text fw-bold border-2 border-dark bg-light">
                        <i class="bi bi-dribbble me-1"></i>SPORT
                    </label>
                    <select name="sport" class="form-select sport-input fw-bold" onchange="this.form.submit()">
                        <option value="all">SEMUA OLAHRAGA</option>
                        @foreach ($sportsList as $sport)
                            <option value="{{ $sport->slug }}" {{ ($filter_sport ?? 'all') == $sport->slug ? 'selected' : '' }}>
                                {{ strtoupper($sport->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="input-group">
                    <label class="input-group-text fw-bold border-2 border-dark bg-light">
                        <i class="bi bi-tags-fill me-1"></i>KATEGORI
                    </label>
                    <select name="category" class="form-select sport-input fw-bold" onchange="this.form.submit()">
                        <option value="all">SEMUA KATEGORI</option>
                        @foreach ($categoriesList as $cat)
                            <option value="{{ $cat->slug }}" {{ ($filter_category ?? 'all') == $cat->slug ? 'selected' : '' }}>
                                {{ strtoupper($cat->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </form>

    <!-- KATALOG BARANG -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse ($equipments as $item)
            <div class="col">
                <div class="sport-card h-100 d-flex flex-column justify-content-between overflow-hidden">
                    <div>
                        <img src="{{ $item->image_url ?: 'https://placehold.co/400x240/ECA72C/111827?text=' . urlencode($item->name) }}"
                             class="card-img-top-retro w-100"
                             alt="{{ $item->name }}">

                        <div class="p-3">
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                <span class="badge sport-badge" style="background-color: #004E98; color: #fff;">
                                    {{ strtoupper($item->sport->name ?? '-') }}
                                </span>
                                <span class="badge sport-badge" style="background-color: #ECA72C; color: #111827;">
                                    {{ strtoupper($item->category->name ?? '-') }}
                                </span>
                            </div>

                            <h5 class="fw-black text-uppercase mb-2 text-dark">{{ $item->name }}</h5>

                            <p class="fs-5 fw-black mb-1" style="color: #FF6B35;">
                                Rp {{ number_format($item->rental_rate, 0, ',', '.') }}
                                <span class="fs-6 text-dark fw-bold">/ {{ strtoupper($item->unit_type) }}</span>
                            </p>

                            <span class="badge sport-badge bg-light text-dark">
                                STOK: {{ $item->stock }}
                            </span>
                        </div>
                    </div>

                    <div class="p-3 pt-0 d-flex gap-2">
                        <button type="button"
                                class="btn btn-sm sport-btn-warning w-100 btn-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditAlat"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-sport="{{ $item->sport_id }}"
                                data-category="{{ $item->category_id }}"
                                data-rate="{{ $item->rental_rate }}"
                                data-unit="{{ $item->unit_type }}"
                                data-stock="{{ $item->stock }}"
                                data-image="{{ $item->image_url }}">
                            <i class="bi bi-pencil-fill"></i> EDIT
                        </button>

                        @if($isAdmin)
                            <button type="button"
                                    class="btn btn-sm sport-btn-danger w-100 btn-delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapusAlat"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $item->name }}">
                                <i class="bi bi-trash-fill"></i> HAPUS
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="sport-static-card p-5">
                    <h4 class="fw-bold text-muted">BARANG TIDAK DITEMUKAN</h4>
                    <p class="mb-0">Coba ganti kata kunci atau pilihan filter kamu.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade sport-modal" id="modalTambahAlat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom border-3 border-dark" style="background-color: #ECA72C;">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-plus-square-fill me-2"></i>TAMBAH ALAT OLAHRAGA
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('rental.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">NAMA BARANG / PERALATAN</label>
                        <input type="text" name="name" class="form-control sport-input" placeholder="Contoh: Raket Tenis Wilson" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">CABANG OLAHRAGA</label>
                            <select name="sport_id" class="form-select sport-input" required>
                                <option value="" disabled selected>-- Pilih Sport --</option>
                                @foreach ($sportsList as $sport)
                                    <option value="{{ $sport->id }}">{{ strtoupper($sport->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">KATEGORI</label>
                            <select name="category_id" class="form-select sport-input" required>
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                @foreach ($categoriesList as $cat)
                                    <option value="{{ $cat->id }}">{{ strtoupper($cat->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">HARGA SEWA (Rp)</label>
                            <input type="number" name="rental_rate" class="form-control sport-input" placeholder="50000" min="0" step="1000" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">SATUAN SEWA</label>
                            <select name="unit_type" class="form-select sport-input" required>
                                <option value="hari">HARI</option>
                                <option value="jam" selected>JAM</option>
                                <option value="sesi">SESI</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">STOK AWAL</label>
                        <input type="number" name="stock" class="form-control sport-input" min="0" value="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">URL GAMBAR (OPSIONAL)</label>
                        <input type="url" name="image_url" class="form-control sport-input" placeholder="https://...">
                    </div>
                </div>

                <div class="modal-footer border-top border-3 border-dark justify-content-between">
                    <button type="button" class="btn sport-btn-outline" data-bs-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn sport-btn-primary px-4">
                        <i class="bi bi-save-fill me-1"></i> SIMPAN BARANG
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade sport-modal" id="modalEditAlat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom border-3 border-dark" style="background-color: #FF6B35; color: #fff;">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-pencil-square me-2"></i>EDIT ALAT OLAHRAGA
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('rental.update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="edit_id">

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">NAMA BARANG / PERALATAN</label>
                        <input type="text" name="name" id="edit_name" class="form-control sport-input" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">CABANG OLAHRAGA</label>
                            <select name="sport_id" id="edit_sport_id" class="form-select sport-input" required>
                                @foreach ($sportsList as $sport)
                                    <option value="{{ $sport->id }}">{{ strtoupper($sport->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">KATEGORI</label>
                            <select name="category_id" id="edit_category_id" class="form-select sport-input" required>
                                @foreach ($categoriesList as $cat)
                                    <option value="{{ $cat->id }}">{{ strtoupper($cat->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">HARGA SEWA (Rp)</label>
                            <input type="number" name="rental_rate" id="edit_rental_rate" class="form-control sport-input" min="0" step="1000" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">SATUAN SEWA</label>
                            <select name="unit_type" id="edit_unit_type" class="form-select sport-input" required>
                                <option value="hari">HARI</option>
                                <option value="jam">JAM</option>
                                <option value="sesi">SESI</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">STOK</label>
                        <input type="number" name="stock" id="edit_stock" class="form-control sport-input" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">URL GAMBAR</label>
                        <input type="url" name="image_url" id="edit_image_url" class="form-control sport-input">
                    </div>
                </div>

                <div class="modal-footer border-top border-3 border-dark justify-content-between">
                    <button type="button" class="btn sport-btn-outline" data-bs-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn sport-btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> UPDATE BARANG
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($isAdmin)
<!-- MODAL HAPUS -->
<div class="modal fade sport-modal" id="modalHapusAlat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-bottom border-3 border-dark bg-danger text-white">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>HAPUS BARANG
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('rental.destroy') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="delete_id">
                <div class="modal-body p-4 text-center">
                    <p class="fw-bold mb-1">Yakin ingin menghapus barang ini?</p>
                    <p class="text-danger fw-black fs-5 mb-0 text-uppercase" id="delete_name"></p>
                </div>
                <div class="modal-footer border-top border-3 border-dark justify-content-between">
                    <button type="button" class="btn sport-btn-outline" data-bs-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn sport-btn-danger">
                        <i class="bi bi-trash-fill me-1"></i> YA, HAPUS
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_sport_id').value = this.dataset.sport;
            document.getElementById('edit_category_id').value = this.dataset.category;
            document.getElementById('edit_rental_rate').value = this.dataset.rate;
            document.getElementById('edit_unit_type').value = this.dataset.unit;
            document.getElementById('edit_stock').value = this.dataset.stock;
            document.getElementById('edit_image_url').value = this.dataset.image || '';
        });
    });

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('delete_id').value = this.dataset.id;
            document.getElementById('delete_name').textContent = this.dataset.name;
        });
    });
});
</script>
@endpush
