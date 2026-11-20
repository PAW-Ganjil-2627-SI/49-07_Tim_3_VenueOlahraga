<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>90 Court - Register</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="garis-retro"></div>

    <div class="kotak-utama">

        <header>
            <h1>Register - 90 Court</h1>
            <p>Buat akun baru untuk mengakses sistem pengelolaan lapangan 90 Court.</p>
        </header>

        <hr class="garis-pemisah">

        @if ($errors->any())
            <div style="background: #f8d7da; color: #721c24; padding: 10px 14px; margin-bottom: 15px; border-radius: 4px;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <main>
            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div style="margin-bottom: 12px;">
                    <label for="username" style="display: block; margin-bottom: 5px;"><strong>Username</strong></label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        style="width: 100%; padding: 8px 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;"
                    >
                </div>

                <div style="margin-bottom: 12px;">
                    <label for="password" style="display: block; margin-bottom: 5px;"><strong>Password</strong></label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        style="width: 100%; padding: 8px 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;"
                    >
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="password_confirmation" style="display: block; margin-bottom: 5px;"><strong>Konfirmasi Password</strong></label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        style="width: 100%; padding: 8px 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;"
                    >
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="tombol tombol-oranye" style="cursor: pointer; border: none;">
                        Daftar
                    </button>

                    <span>
                        Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
                    </span>
                </div>
            </form>
        </main>

        <hr class="garis-pemisah">

        <footer>
            <p>Dibuat oleh: Adrian Pasha Fairuz Rachman | NIM: 102022530012 | Kelas: SI4907</p>
        </footer>

    </div>

</body>
</html>