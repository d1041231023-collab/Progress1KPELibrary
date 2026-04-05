<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog Buku — E-Library MTsN 2 Pontianak</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{background:#f5f7f8;color:#111}
header{background:#000;padding:18px 70px;display:flex;justify-content:space-between;align-items:center}
.logo{color:#14b8a6;font-weight:600;font-size:18px}
nav a{color:#fff;text-decoration:none;margin-left:28px;font-size:13px;transition:.3s}
nav a:hover{color:#14b8a6}
.hero-sub{background:#0f766e;padding:40px 70px;color:#fff}
.hero-sub h1{font-size:26px;font-weight:600;margin-bottom:8px}
.hero-sub p{font-size:13px;opacity:.8}
.search-bar{display:flex;gap:10px;margin-top:20px;flex-wrap:wrap}
.search-bar input,.search-bar select{padding:11px 16px;border:none;border-radius:8px;font-size:13px;font-family:'Poppins',sans-serif;outline:none}
.search-bar input{flex:1;min-width:200px}
.search-bar select{min-width:160px}
.search-bar button{background:#000;color:#fff;border:none;padding:11px 24px;border-radius:8px;cursor:pointer;font-size:13px}
.content{padding:40px 70px}
.result-info{font-size:13px;color:#6b7280;margin-bottom:20px}
.book-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px}
.book-card{background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;transition:.2s}
.book-card:hover{box-shadow:0 8px 24px rgba(0,0,0,.08);transform:translateY(-3px)}
.book-cover{height:160px;background:linear-gradient(135deg,#0f766e,#14b8a6);display:flex;align-items:center;justify-content:center;font-size:48px}
.book-body{padding:14px}
.book-body h3{font-size:13px;font-weight:600;color:#111827;margin-bottom:4px;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.book-body p{font-size:12px;color:#6b7280;margin-bottom:8px}
.book-meta{display:flex;justify-content:space-between;align-items:center}
.badge{display:inline-flex;padding:3px 8px;border-radius:20px;font-size:10px;font-weight:500}
.badge-teal{background:#f0fdfa;color:#0f766e}
.badge-green{background:#dcfce7;color:#16a34a}
.badge-red{background:#fee2e2;color:#dc2626}
.stok{font-size:11px;color:#9ca3af}
.no-result{text-align:center;padding:60px;color:#9ca3af}
.no-result p{font-size:30px;margin-bottom:10px}
.pagination{display:flex;gap:6px;margin-top:30px;justify-content:center}
.pagination a,.pagination span{padding:8px 14px;border-radius:8px;font-size:13px;text-decoration:none;border:1px solid #e5e7eb;color:#374151}
.pagination .active span{background:#111827;color:#fff;border-color:#111827}
footer{background:#000;color:#fff;padding:40px 70px;text-align:center;font-size:13px;opacity:.7;margin-top:60px}
@media(max-width:700px){header{flex-direction:column;gap:12px;padding:18px 20px}.hero-sub{padding:30px 20px}.content{padding:24px 20px}}
</style>
</head>
<body>
<header>
  <div class="logo">🖼️ Perpustakaan Ki Hajar Dewantara</div>
  <nav>
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('katalog') }}" style="color:#14b8a6">Katalog Buku</a>
    <a href="{{ route('login') }}">Login Admin</a>
  </nav>
</header>

<div class="hero-sub">
  <h1>Katalog Buku Perpustakaan</h1>
  <p>Temukan buku yang kamu cari dari koleksi perpustakaan MTsN 2 Pontianak</p>
  <form method="GET" action="{{ route('katalog') }}" class="search-bar">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau pengarang...">
    <select name="kategori">
      <option value="">Semua Kategori</option>
      @foreach($kategori as $k)
        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
      @endforeach
    </select>
    <button type="submit">🔍 Cari</button>
  </form>
</div>

<div class="content">
  <div class="result-info">
    Menampilkan <strong>{{ $buku->total() }}</strong> buku
    @if(request('search')) untuk pencarian "<strong>{{ request('search') }}</strong>" @endif
  </div>

  @if($buku->count())
    <div class="book-grid">
      @foreach($buku as $b)
      <div class="book-card">
        <div class="book-cover">📖</div>
        <div class="book-body">
          <h3>{{ $b->judul }}</h3>
          <p>{{ $b->pengarang }}</p>
          <div class="book-meta">
            <span class="badge badge-teal">{{ $b->kategori->nama ?? '-' }}</span>
            <span class="stok {{ $b->stok > 0 ? '' : 'badge-red' }}">
              @if($b->stok > 0) Tersedia: {{ $b->stok }} @else Habis @endif
            </span>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    <div class="pagination">{{ $buku->links() }}</div>
  @else
    <div class="no-result">
      <p>📭</p>
      <div>Buku tidak ditemukan.</div>
    </div>
  @endif
</div>

<footer>© 2026 Perpustakaan MTsN 2 Pontianak</footer>
</body>
</html>
