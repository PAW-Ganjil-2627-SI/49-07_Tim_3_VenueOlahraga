<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>90 Court - Edit Lapangan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="garis-retro"></div>

    <div class="kotak-utama">

        <header>
            <h1>Edit Data Lapangan</h1>
            <p>Ubah informasi data lapangan di bawah ini.</p>
            <p>
                <a href="{{ route('lapangan.daftar') }}" class="tombol tombol-krem">← Kembali ke Halaman Utama</a>
            </p>
        </header>

        <hr class="garis-pemisah">

        @if ($errors->any())
        <div style="background: #ffcccc; color: #990000; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <main>
            <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <p>
                    <label for="nama_lapangan">Nama Lapangan / Arena:</label><br>
                    <input type="text" id="nama_lapangan" name="nama_lapangan" class="input-kotak" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>
                </p>

                <p>
                    <label for="jenis_lapangan">Jenis Lapangan / Kategori:</label><br>
                    <input type="text" id="jenis_lapangan" name="jenis_lapangan" class="input-kotak" value="{{ old('jenis_lapangan', $lapangan->jenis_lapangan) }}" required>
                </p>

                <p>
                    <label for="harga_per_jam">Harga per Jam (Rp):</label><br>
                    <input type="number" id="harga_per_jam" name="harga_per_jam" class="input-kotak" value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" required>
                </p>

                <p>
                    <label for="status">Status Ketersediaan:</label><br>
                    <select id="status" name="status" class="input-kotak" required>
                        <option value="Tersedia" {{ old('status', $lapangan->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Maintenance" {{ old('status', $lapangan->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </p>

                <p>
                    <button type="submit" class="tombol tombol-oranye">Perbarui Data</button>
                    <a href="{{ route('lapangan.daftar') }}" class="tombol tombol-krem" style="text-decoration: none; display: inline-block;">Batal</a>
                </p>

            </form>
        </main>

        <hr class="garis-pemisah">

        <footer>
            <p>Dibuat oleh: Adrian Pasha Fairuz Rachman | NIM: 102022530012 | Kelas: SI4907</p>
        </footer>

    </div>

</body>
</html>