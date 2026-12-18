<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10100e">
    <title>Masuk Admin — CILZIE BERSATU</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; background: #10100e; color: #fffefa; font-family: Arial, sans-serif; }
        main { width: min(100%, 420px); padding: 36px; border: 1px solid #38352b; background: #181815; }
        .brand { margin: 0 0 8px; color: #e9cb7d; font-size: 12px; letter-spacing: .18em; text-transform: uppercase; }
        h1 { margin: 0 0 8px; font-size: 27px; }
        .intro { margin: 0 0 28px; color: #aaa9a1; font-size: 14px; line-height: 1.6; }
        label { display: block; margin: 18px 0 7px; font-size: 13px; }
        input { width: 100%; min-height: 44px; padding: 10px 12px; border: 1px solid #4b493f; border-radius: 0; background: #10100e; color: #fffefa; font: inherit; }
        input:focus { outline: 2px solid #d7b76a; outline-offset: 2px; }
        button { width: 100%; min-height: 46px; margin-top: 24px; border: 0; background: #d7b76a; color: #17150f; font: 700 14px Arial, sans-serif; cursor: pointer; }
        .error { margin: 6px 0 0; color: #ffb4a9; font-size: 12px; }
        .back { display: inline-block; margin-top: 22px; color: #d7b76a; font-size: 13px; text-decoration: none; }
        .back:focus-visible { outline: 2px solid #e9cb7d; outline-offset: 4px; }
    </style>
</head>
<body>
    <main>
        <p class="brand">CILZIE BERSATU</p>
        <h1>Masuk admin</h1>
        <p class="intro">Gunakan akun admin yang telah disiapkan untuk mengelola situs.</p>
        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email') <p class="error" role="alert">{{ $message }}</p> @enderror

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password') <p class="error" role="alert">{{ $message }}</p> @enderror

            <button type="submit">Masuk</button>
        </form>
        <a class="back" href="{{ url('/') }}">← Kembali ke beranda</a>
    </main>
</body>
</html>
