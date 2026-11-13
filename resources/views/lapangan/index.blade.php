<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>90 Court - Daftar Lapangan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="garis-retro"></div>

    <div class="kotak-utama">

        @auth
        <div style="background: #e9ecef; padding: 10px 15px; margin-bottom: 15px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span>Halo, <strong>{{ auth()->user()->username }}</strong></span> | 
                <span>Role: <strong style="text-transform: uppercase;">{{ auth()->user()->role }}</strong></span>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" style="background: #ff4d4d; color: white; padding: 6px 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">
                    Logout
                </button>
            </form>
        </div>
        @endauth

        <header>
            <h1>Daftar Arena / Lapangan - 90 Court</h1>
            <p>Kelola data lapangan olahraga dengan mudah dan cepat.</p>
            <p>
                <a href="{{ route('lapangan.create') }}" class="tombol tombol-oranye">+ Tambah Lapangan Baru</a>
            </p>
        </header>

        <hr class="garis-pemisah">

        @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            {{ session('success') }}
        </div>
        @endif

        <main>
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f2f2f2;">
                        <th>No</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis</th>
                        <th>Harga / Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lapangan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama_lapangan }}</td>
                        <td>{{ $item->jenis_lapangan }}</td>
                        <td>Rp {{ number_format($item->harga_per_jam, 0, ',', '.') }}</td>
                        <td>
                            <span style="padding: 3px 8px; border-radius: 3px; background: {{ $item->status == 'Tersedia' ? '#d4edda' : '#f8d7da' }}; color: {{ $item->status == 'Tersedia' ? '#155724' : '#721c24' }};">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>
                            {{-- Tombol Edit (Bisa dilihat oleh Admin dan Petugas) --}}
                            <a href="{{ route('lapangan.edit', $item->id) }}" class="tombol tombol-biru">Edit</a>
                            
                            @auth
                                @if(auth()->user()->role === 'admin')
                                <form action="{{ route('lapangan.destroy', $item->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol tombol-merah" style="cursor: pointer;">Hapus</button>
                                </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">Belum ada data lapangan yang terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </main>

        <hr class="garis-pemisah">

        <footer>
            <p>Dibuat oleh: Adrian Pasha Fairuz Rachman | NIM: 102022530012 | Kelas: SI4907</p>
        </footer>

    </div>

</body>
</html>