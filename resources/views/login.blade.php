<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — E-Library MTsN 2 Pontianak</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{min-height:100vh;display:flex;justify-content:center;align-items:center;background:linear-gradient(135deg,#0f766e,#14b8a6,#064e3b);padding:20px}
.login-container{background:#fff;width:100%;max-width:360px;padding:36px 30px;border-radius:16px;box-shadow:0 20px 40px rgba(0,0,0,.2)}
.logo{text-align:center;margin-bottom:16px;font-size:40px}
h1{text-align:center;font-size:17px;font-weight:600;color:#111827;margin-bottom:4px}
.subtitle{text-align:center;font-size:12px;color:#6b7280;margin-bottom:24px}
.form-group{margin-bottom:15px}
label{display:block;font-size:12px;font-weight:500;color:#111827;margin-bottom:5px}
input{width:100%;padding:10px 12px;border-radius:8px;border:1px solid #d1d5db;outline:none;transition:.3s;font-size:13px;font-family:'Poppins',sans-serif}
input:focus{border-color:#14b8a6;box-shadow:0 0 0 2px rgba(20,184,166,.2)}
input.is-invalid{border-color:#dc2626}
.invalid-feedback{color:#dc2626;font-size:11px;margin-top:4px}
.btn-login{width:100%;padding:11px;border:none;border-radius:10px;background:#111827;color:#fff;font-size:13px;font-weight:500;cursor:pointer;transition:.2s;margin-top:4px}
.btn-login:hover{background:#0f766e}
.alert-danger{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;border-radius:8px;padding:10px 14px;font-size:12px;margin-bottom:16px}
.back-link{text-align:center;margin-top:18px;font-size:12px}
.back-link a{color:#0f766e;text-decoration:none;font-weight:500}
.back-link a:hover{text-decoration:underline}
.footer{text-align:center;font-size:10px;color:#9ca3af;margin-top:20px}
</style>
</head>
<body>
<div class="login-container">

  <div class="logo">🖼️</div>
  <h1>E-Library MTsN 2 Pontianak</h1>
  <p class="subtitle">Masuk untuk mengelola perpustakaan</p>

  @if($errors->any())
    <div class="alert-danger">
      @foreach($errors->all() as $e) ⚠️ {{ $e }}<br> @endforeach
    </div>
  @endif

  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email"
             class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
             value="{{ old('email') }}"
             placeholder="admin@mtsn2ptk.sch.id"
             required autofocus>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password"
             class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
             placeholder="Masukkan password"
             required>
      @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn-login">🔐 Masuk</button>
  </form>

  <div class="back-link">
    <a href="{{ route('home') }}">← Kembali ke Beranda</a>
  </div>

  <div class="footer">© 2026 Perpustakaan MTsN 2 Pontianak</div>
</div>
</body>
</html>
