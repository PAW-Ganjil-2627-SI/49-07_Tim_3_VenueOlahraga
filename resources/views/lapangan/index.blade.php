@extends('Layout.app')

@section('title', 'Court 90 - Daftar Lapangan & Area')

@section('content')
<div class="container">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
      <h1 class="h3 fw-black text-dark text-uppercase mb-1" style="letter-spacing: -0.5px;">
        Manajemen Lapangan & Area Arena
      </h1>
      <p class="text-dark fw-medium small mb-0 opacity-75">
        Master data lapangan olahraga, jenis lantai/rumput, tarif per jam, dan status fisik
      </p>
    </div>
    <div>
      <a href="{{ route('lapangan.create') }}" class="btn sport-btn-primary px-3 py-2 fw-bold">
        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Lapangan Baru
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success border-2 border-dark fw-bold mb-4">
      <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    </div>
  @endif

  <div class="sport-static-card overflow-hidden">
    <div class="table-responsive">
      <table class="table table-hover table-sport align-middle mb-0">
        <thead>
          <tr>
            <th scope="col" class="ps-3 py-3">No</th>
            <th scope="col" class="py-3">Nama Lapangan</th>
            <th scope="col" class="py-3">Jenis Rumput / Lantai</th>
            <th scope="col" class="py-3">Harga / Jam</th>
            <th scope="col" class="py-3">Status Fisik</th>
            <th scope="col" class="py-3 text-end pe-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($lapangan as $index => $item)
            <tr>
              <td class="ps-3 fw-bold">{{ $index + 1 }}</td>
              <td class="fw-bold text-dark">{{ $item->nama_lapangan }}</td>
              <td>{{ $item->jenis_lapangan }}</td>
              <td class="fw-bold text-danger">Rp {{ number_format($item->harga_per_jam, 0, ',', '.') }}</td>
              <td>
                <span class="badge sport-badge px-2 py-1 {{ $item->status === 'Tersedia' ? 'bg-success text-white' : 'bg-warning text-dark' }}">
                  {{ $item->status }}
                </span>
              </td>
              <td class="text-end pe-3">
                <div class="d-inline-flex gap-2">
                  <a href="{{ route('lapangan.edit', $item->id) }}" class="btn btn-sm sport-btn-warning py-1 px-2">
                    <i class="bi bi-pencil-fill me-1"></i> Edit
                  </a>
                  @if(auth()->user()->role === 'admin')
                    <form action="{{ route('lapangan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lapangan ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm sport-btn-danger py-1 px-2">
                        <i class="bi bi-trash-fill me-1"></i> Hapus
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4 text-muted">
                Belum ada data lapangan yang terdaftar.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
