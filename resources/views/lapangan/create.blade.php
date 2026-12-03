@extends('Layout.app')

@section('title', 'Tambah Lapangan - Court 90')

@section('content')
<div class="container">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
      <h1 class="h3 fw-black text-dark text-uppercase mb-1">Tambah Lapangan Baru</h1>
    </div>
    <div>
      <a href="{{ route('lapangan.daftar') }}" class="btn sport-btn-outline px-3 py-2 fw-bold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
      </a>
    </div>
  </div>

  @if($errors->any())
    <div class="alert alert-danger border-2 border-dark fw-bold mb-4">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">
      <div class="sport-static-card bg-white p-4 p-md-5">
        <form action="{{ route('lapangan.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="nama_lapangan" class="form-label fw-bold text-uppercase small">Nama Lapangan <span class="text-danger">*</span></label>
            <input type="text" class="form-control sport-input" id="nama_lapangan" name="nama_lapangan" value="{{ old('nama_lapangan') }}" placeholder="Contoh: Court Alpha Futsal" required>
          </div>

          <div class="mb-3">
            <label for="jenis_lapangan" class="form-label fw-bold text-uppercase small">Jenis Rumput / Lantai <span class="text-danger">*</span></label>
            <input type="text" class="form-control sport-input" id="jenis_lapangan" name="jenis_lapangan" value="{{ old('jenis_lapangan') }}" placeholder="Contoh: Rumput Sintetis FIFA / Karpet Vinyl" required>
          </div>

          <div class="row mb-3">
            <div class="col-md-6 mb-3 mb-md-0">
              <label for="harga_per_jam" class="form-label fw-bold text-uppercase small">Harga per Jam (Rp) <span class="text-danger">*</span></label>
              <input type="number" class="form-control sport-input" id="harga_per_jam" name="harga_per_jam" value="{{ old('harga_per_jam') }}" min="0" placeholder="Contoh: 150000" required>
            </div>
            <div class="col-md-6">
              <label for="status" class="form-label fw-bold text-uppercase small">Status Fisik <span class="text-danger">*</span></label>
              <select class="form-select sport-input" id="status" name="status" required>
                <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
              </select>
            </div>
          </div>

          <hr class="border-dark border-2 my-4 opacity-100">

          <div class="d-flex justify-content-end gap-2">
            <button type="reset" class="btn sport-btn-outline px-4">Reset</button>
            <button type="submit" class="btn sport-btn-primary px-5">
              <i class="bi bi-save2-fill me-1"></i> Simpan Lapangan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
