<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Travelink Wisata</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('mydesign/admin.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-brand">
            <h1>Travelink Wisata</h1>
            <p>Admin Panel</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="post">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            @error('username')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn btn-gold btn-block">Login</button>
        </form>

        <a class="login-back" href="{{ route('home') }}">← Kembali ke website</a>
    </div>
</body>
</html>
