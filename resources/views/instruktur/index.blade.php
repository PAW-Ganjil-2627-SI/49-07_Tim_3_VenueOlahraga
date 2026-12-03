@extends('Layout.app')

@section('title', 'Court 90 - Manajemen Instruktur & Coach')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success border-2 border-dark fw-bold mb-4">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-2 border-dark fw-bold mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Hero Banner -->
    <div class="sport-static-card p-4 p-md-5 mb-4" style="background-color: #FF6B35; color: #ffffff;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge sport-badge bg-dark text-white mb-2 fs-6">MODUL D • INSTRUKTUR & COACH</span>
                <h1 class="display-6 fw-black text-uppercase mb-2">Pengelolaan Instruktur & Coach Mitra</h1>
                <p class="fw-medium mb-3">
                    Sistem pendataan resmi lisensi instruktur, keahlian cabang olahraga (<span class="fw-bold text-warning">Futsal, Badminton, Basket, Padel</span>), serta tarif pelatihan terintegrasi venue.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#coach-section" class="btn sport-btn-secondary">
                        <i class="bi bi-search me-1"></i> Pencarian Coach
                    </a>
                    <button type="button" class="btn sport-btn-warning" data-bs-toggle="modal" data-bs-target="#addCoachModal">
                        <i class="bi bi-patch-check-fill me-1"></i> Tambah Pelatih Baru
                    </button>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <i class="bi bi-person-workspace display-1 text-dark opacity-75" style="font-size: 7.5rem;"></i>
            </div>
        </div>
    </div>

    <div id="coach-section">
        <!-- Filter Bar -->
        <form method="GET" action="{{ route('coaches.index') }}" class="sport-static-card p-3 mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-dark text-white border-2 border-dark fw-bold">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control sport-input" placeholder="Cari Nama / No. Lisensi..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="sport" class="form-select sport-input" onchange="this.form.submit()">
                        <option value="">Semua Cabang Olahraga</option>
                        <option value="Futsal" {{ $sport === 'Futsal' ? 'selected' : '' }}>Futsal</option>
                        <option value="Badminton" {{ $sport === 'Badminton' ? 'selected' : '' }}>Badminton</option>
                        <option value="Basket" {{ $sport === 'Basket' ? 'selected' : '' }}>Basket</option>
                        <option value="Padel" {{ $sport === 'Padel' ? 'selected' : '' }}>Padel</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select sport-input" onchange="this.form.submit()">
                        <option value="">Semua Status Mitra</option>
                        <option value="Aktif" {{ $status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Non-Aktif" {{ $status === 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn sport-btn-primary py-2 px-3"><i class="bi bi-filter"></i></button>
                    <a href="{{ route('coaches.index') }}" class="btn sport-btn-outline py-2 px-3" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>

        <!-- Stats Counters -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="sport-static-card p-3 text-center bg-white">
                    <div class="small fw-bold text-muted text-uppercase">Total Coach</div>
                    <div class="fs-2 fw-black sport-heading">{{ $totalCoach }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="sport-static-card p-3 text-center" style="background-color: #ECA72C;">
                    <div class="small fw-bold text-dark text-uppercase">Mitra Aktif</div>
                    <div class="fs-2 fw-black sport-heading">{{ $activeCoach }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="sport-static-card p-3 text-center" style="background-color: #FF6B35; color: #fff;">
                    <div class="small fw-bold text-uppercase">Berlisensi</div>
                    <div class="fs-2 fw-black sport-heading">{{ $certifiedCoach }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="sport-static-card p-3 text-center" style="background-color: #004E98; color: #fff;">
                    <div class="small fw-bold text-uppercase">Cabang Olahraga</div>
                    <div class="fs-2 fw-black sport-heading">4 Cabang</div>
                </div>
            </div>
        </div>

        <!-- Grid View -->
        <div class="row g-4">
            @php
                $coachesArray = $coaches->map(fn($c) => $c->toArray())->values()->all();
            @endphp

            @forelse($coaches as $coach)
                @php
                    $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($coach->name) . '&background=111827&color=fff&bold=true';
                    $avatarUrl = !empty($coach->avatar) ? $coach->avatar : $defaultAvatar;
                    $sportBg = match(strtolower($coach->sport ?? '')) {
                        'futsal' => '#ECA72C; color: #111827;',
                        'badminton' => '#FF6B35; color: #ffffff;',
                        'basket' => '#004E98; color: #ffffff;',
                        default => '#2EC4B6; color: #111827;',
                    };
                @endphp

                <div class="col-md-6 col-lg-4">
                    <div class="sport-card p-3 h-100 d-flex flex-column justify-content-between bg-white">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge sport-badge" style="background-color: {{ $sportBg }}">{{ $coach->sport }}</span>
                                <span class="d-flex align-items-center gap-1 small fw-bold">
                                    <span class="coach-status {{ $coach->status === 'Aktif' ? 'status-active' : 'status-inactive' }}"></span>
                                    {{ $coach->status }}
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="{{ $avatarUrl }}" class="coach-avatar rounded-circle" alt="{{ $coach->name }}" onerror="this.src='{{ $defaultAvatar }}'">
                                <div>
                                    <h5 class="fw-bold mb-1 sport-heading">{{ $coach->name }}</h5>
                                    <div class="badge sport-badge mb-1" style="background-color: #004E98; color: #fff;">
                                        <i class="bi bi-card-heading me-1"></i>{{ $coach->license ?? 'NON-LISENSI' }}
                                    </div>
                                    <div class="small fw-semibold text-muted">
                                        <i class="bi bi-clock-history me-1"></i>Pengalaman {{ $coach->exp }} Tahun
                                    </div>
                                </div>
                            </div>

                            <p class="small text-dark fw-normal mb-3">
                                {{ $coach->bio ?: 'Instruktur mitra berpengalaman untuk mendampingi latihan private maupun tim.' }}
                            </p>
                        </div>

                        <div>
                            <div class="p-2 border border-2 border-dark rounded-2 mb-3 bg-light d-flex justify-content-between align-items-center">
                                <span class="small fw-bold text-uppercase">Tarif Sesi:</span>
                                <span class="fw-black text-danger sport-heading fs-6">Rp {{ number_format($coach->rate, 0, ',', '.') }}</span>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm sport-btn-secondary py-1 px-2" onclick="openDetailModal({{ $coach->id }})" title="Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm sport-btn-warning flex-grow-1 py-1 btn-edit-coach"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editCoachModal"
                                    data-id="{{ $coach->id }}"
                                    data-name="{{ $coach->name }}"
                                    data-sport="{{ $coach->sport }}"
                                    data-license="{{ $coach->license }}"
                                    data-exp="{{ $coach->exp }}"
                                    data-rate="{{ $coach->rate }}"
                                    data-avatar="{{ $coach->avatar }}"
                                    data-bio="{{ $coach->bio }}"
                                    data-status="{{ $coach->status }}"
                                >
                                    <i class="bi bi-pencil-fill me-1"></i> Edit
                                </button>

                                @if(auth()->check() && auth()->user()->role === 'admin')
                                    <form action="{{ route('coaches.destroy', $coach->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus coach ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm sport-btn-danger py-1 px-2">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="sport-static-card p-5 bg-white">
                        <i class="bi bi-emoji-frown display-3 text-muted"></i>
                        <h4 class="mt-3 fw-bold">Data Instruktur/Coach Tidak Ditemukan</h4>
                        <p class="text-muted mb-0">Coba ubah kata kunci pencarian atau reset filter.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- MODAL DETAIL COACH -->
<div class="modal fade sport-modal" id="detailCoachModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom border-3 border-dark" style="background-color: #004E98;">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-person-lines-fill me-2"></i>PROFIL INSTRUKTUR MITRA</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center" id="detailModalBody"></div>
            <div class="modal-footer border-top border-3 border-dark justify-content-between">
                <button type="button" class="btn sport-btn-primary py-1 px-3" data-bs-dismiss="modal">Tutup</button>
                <span class="small fw-bold text-muted">Court 90 • Modul D</span>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH COACH -->
<div class="modal fade sport-modal" id="addCoachModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom border-3 border-dark" style="background-color: #FF6B35;">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-person-plus-fill me-2"></i>TAMBAH PELATIH BARU</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('coaches.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control sport-input" placeholder="Contoh: Coach Budi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Cabang Olahraga</label>
                        <select name="sport" class="form-select sport-input" required>
                            <option value="Futsal">Futsal</option>
                            <option value="Badminton">Badminton</option>
                            <option value="Basket">Basket</option>
                            <option value="Padel">Padel</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Nomor Lisensi</label>
                        <input type="text" name="license" class="form-control sport-input" placeholder="Contoh: LIC-12345" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Pengalaman (Tahun)</label>
                            <input type="number" name="exp" class="form-control sport-input" placeholder="Contoh: 3" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Tarif Sesi (Rp)</label>
                            <input type="number" name="rate" class="form-control sport-input" placeholder="Contoh: 50000" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">URL Foto Avatar (Opsional)</label>
                        <input type="url" name="avatar" class="form-control sport-input" placeholder="https://...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Bio Singkat (Opsional)</label>
                        <textarea name="bio" class="form-control sport-input" rows="2" placeholder="Catatan keahlian instruktur..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Status</label>
                        <select name="status" class="form-select sport-input" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top border-3 border-dark justify-content-between">
                    <button type="button" class="btn sport-btn-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn sport-btn-primary px-4">Simpan Coach</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT COACH -->
<div class="modal fade sport-modal" id="editCoachModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom border-3 border-dark" style="background-color: #004E98;">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-pencil-square me-2"></i>EDIT DATA PELATIH</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCoachForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Nama Lengkap</label>
                        <input type="text" name="name" id="edit_name" class="form-control sport-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Cabang Olahraga</label>
                        <select name="sport" id="edit_sport" class="form-select sport-input" required>
                            <option value="Futsal">Futsal</option>
                            <option value="Badminton">Badminton</option>
                            <option value="Basket">Basket</option>
                            <option value="Padel">Padel</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Nomor Lisensi</label>
                        <input type="text" name="license" id="edit_license" class="form-control sport-input" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Pengalaman (Tahun)</label>
                            <input type="number" name="exp" id="edit_exp" class="form-control sport-input" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Tarif Sesi (Rp)</label>
                            <input type="number" name="rate" id="edit_rate" class="form-control sport-input" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">URL Foto Avatar (Opsional)</label>
                        <input type="url" name="avatar" id="edit_avatar" class="form-control sport-input">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Bio Singkat (Opsional)</label>
                        <textarea name="bio" id="edit_bio" class="form-control sport-input" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Status</label>
                        <select name="status" id="edit_status" class="form-select sport-input" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top border-3 border-dark justify-content-between">
                    <button type="button" class="btn sport-btn-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn sport-btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const editButtons = document.querySelectorAll('.btn-edit-coach');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('editCoachForm').action = '/coaches/' + id;
            document.getElementById('edit_name').value = this.getAttribute('data-name') || '';
            document.getElementById('edit_sport').value = this.getAttribute('data-sport') || 'Futsal';
            document.getElementById('edit_license').value = this.getAttribute('data-license') || '';
            document.getElementById('edit_exp').value = this.getAttribute('data-exp') || 0;
            document.getElementById('edit_rate').value = this.getAttribute('data-rate') || 0;
            document.getElementById('edit_avatar').value = this.getAttribute('data-avatar') || '';
            document.getElementById('edit_bio').value = this.getAttribute('data-bio') || '';
            document.getElementById('edit_status').value = this.getAttribute('data-status') || 'Aktif';
        });
    });
});

const coachesData = @json($coachesArray);
const detailModalEl = document.getElementById('detailCoachModal');
const detailCoachModal = new bootstrap.Modal(detailModalEl);

function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number || 0);
}

function openDetailModal(id) {
    const c = coachesData.find(item => item.id == id);
    if (c) {
        const defaultAvatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(c.name)}&background=111827&color=FFF&bold=true`;
        const avatarUrl = c.avatar ? c.avatar : defaultAvatar;

        const detailHtml = `
            <img src="${avatarUrl}" class="coach-avatar rounded-circle mb-3 mx-auto" style="width:110px; height:110px;" alt="${c.name}">
            <h4 class="fw-bold sport-heading mb-1">${c.name}</h4>
            <div class="mb-3">
                <span class="badge sport-badge bg-dark text-white me-1">${c.sport}</span>
                <span class="badge sport-badge" style="background-color:#004E98;color:#fff;"><i class="bi bi-card-heading me-1"></i>${c.license || '-'}</span>
            </div>

            <div class="p-3 border border-2 border-dark rounded-2 bg-white mb-3 text-start">
                <div class="row g-2">
                    <div class="col-6 fw-bold">Pengalaman:</div>
                    <div class="col-6 text-end">${c.exp} Tahun Kepelatihan</div>
                    <div class="col-6 fw-bold">Tarif Melatih:</div>
                    <div class="col-6 text-end text-danger fw-bold">${formatRupiah(c.rate)} / Sesi</div>
                    <div class="col-6 fw-bold">Status Mitra:</div>
                    <div class="col-6 text-end"><span class="badge ${c.status === 'Aktif' ? 'bg-success' : 'bg-danger'}">${c.status}</span></div>
                </div>
            </div>

            <div class="text-start">
                <h6 class="fw-bold text-uppercase mb-1"><i class="bi bi-info-circle me-1"></i>Bio & Catatan Instruktur:</h6>
                <p class="small text-muted p-2 border border-2 border-dark rounded-2 bg-light mb-0">
                    ${c.bio || 'Tidak ada catatan khusus.'}
                </p>
            </div>
        `;
        document.getElementById('detailModalBody').innerHTML = detailHtml;
        detailCoachModal.show();
    }
}
</script>
@endpush
