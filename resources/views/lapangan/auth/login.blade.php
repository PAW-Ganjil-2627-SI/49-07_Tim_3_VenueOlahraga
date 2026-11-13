<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - 90 Court</title>
</head>
<body style="font-family: sans-serif; background: #f4f4f4; padding: 50px;">

    <div style="max-width: 400px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <h2>Login 90 Court</h2>

        @if ($errors->any())
            <div style="background: #ffcccc; color: #990000; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label>Email:</label><br>
                <input type="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 8px; margin-top: 5px;" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Password:</label><br>
                <input type="password" name="password" style="width: 100%; padding: 8px; margin-top: 5px;" required>
            </div>

            <button type="submit" style="width: 100%; padding: 10px; background: #333; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Masuk / Login
            </button>
        </form>
    </div>

</body>
</html>