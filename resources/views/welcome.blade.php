<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perpustakaan Digital MTsN 2 Pontianak</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{background:#f5f7f8;color:#111}
header{background:#000;padding:18px 70px;display:flex;justify-content:space-between;align-items:center}
.logo{color:#14b8a6;font-weight:600;font-size:20px}
nav a{color:#fff;text-decoration:none;margin-left:30px;font-size:14px;transition:.3s}
nav a:hover{color:#14b8a6}
nav a.btn-nav{background:#0f766e;padding:8px 18px;border-radius:8px;font-size:13px}
nav a.btn-nav:hover{background:#14b8a6;color:#fff}
.hero{display:grid;grid-template-columns:1fr 1fr;min-height:90vh}
.hero-left{background:#0f766e;color:#fff;padding:80px;display:flex;flex-direction:column;justify-content:center}
.hero-left h1{font-size:40px;margin-bottom:20px}
.hero-left p{font-size:15px;margin-bottom:30px;opacity:.9}
.search-box{display:flex;background:#fff;border-radius:40px;overflow:hidden}
.search-box input{flex:1;border:none;padding:15px 20px;outline:none;font-size:14px;font-family:'Poppins',sans-serif}
.search-box a{background:#000;color:#fff;border:none;padding:0 30px;cursor:pointer;text-decoration:none;display:flex;align-items:center;font-size:14px}
.search-box a:hover{background:#111}
.hero-right{background:url('https://images.unsplash.com/photo-1516979187457-637abb4f9353') center/cover no-repeat}
.features{padding:80px 70px;background:#fff;text-align:center}
.features h2{color:#0f766e;margin-bottom:50px;font-size:26px}
.feature-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px}
.feature-card{background:#f1f5f9;padding:35px;border-radius:15px;transition:.3s}
.feature-card:hover{transform:translateY(-5px);box-shadow:0 15px 30px rgba(0,0,0,.1)}
.feature-card .icon{font-size:36px;margin-bottom:14px}
.feature-card h3{margin-bottom:10px;color:#111827}
.feature-card p{font-size:14px;color:#475569}
.stats{background:#0f766e;padding:60px 70px;display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:20px;text-align:center}
.stat{color:#fff}
.stat .num{font-size:40px;font-weight:700;color:#14b8a6}
.stat .lbl{font-size:14px;opacity:.85}
footer{background:#000;color:#fff;padding:60px 70px}
.footer-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px}
.footer-info h3{color:#14b8a6;margin-bottom:15px}
.footer-info p{font-size:14px;margin-bottom:8px;line-height:1.6}
.map iframe{width:100%;height:250px;border:none;border-radius:10px}
.footer-bottom{margin-top:40px;text-align:center;font-size:13px;opacity:.7}
@media(max-width:900px){.hero{grid-template-columns:1fr}.hero-left{padding:50px 30px}.hero-right{height:300px}.hero-right{min-height:300px}header{flex-direction:column;gap:15px;padding:20px}.features{padding:60px 30px}footer{padding:50px 30px}.footer-grid{grid-template-columns:1fr}.stats{padding:40px 30px}}
</style>
</head>
<body>
<header>
  <div class="logo">🖼️ Perpustakaan Ki Hajar Dewantara</div>
  <nav>
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('katalog') }}">Katalog Buku</a>
    <a href="#informasi">Informasi</a>
    <a href="{{ route('login') }}" class="btn-nav">Login Admin</a>
  </nav>
</header>

<section class="hero">
  <div class="hero-left">
    <h1>Digital Library MTsN 2 Pontianak</h1>
    <p>Sistem perpustakaan digital untuk mempermudah siswa dalam mencari buku, meminjam, dan mengakses informasi literasi sekolah.</p>
    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Cari buku, penulis, atau kategori...">
      <a id="searchBtn" href="{{ route('katalog') }}">Cari →</a>
    </div>
  </div>
  <div class="hero-right"></div>
</section>

<section class="features">
  <h2>Fitur Sistem Perpustakaan</h2>
  <div class="feature-grid">
    <div class="feature-card"><div class="icon">🖼️</div><h3>Katalog Buku</h3><p>Siswa dapat melihat dan mencari daftar buku yang tersedia secara digital kapan saja.</p></div>
    <div class="feature-card"><div class="icon">🖼️</div><h3>Peminjaman Buku</h3><p>Sistem membantu pengelolaan peminjaman dan pengembalian buku secara terstruktur.</p></div>
    <div class="feature-card"><div class="icon">🖼️</div><h3>Manajemen Anggota</h3><p>Admin dapat mengelola data siswa dan guru sebagai anggota perpustakaan.</p></div>
    <div class="feature-card"><div class="icon">🖼️</div><h3>Laporan Perpustakaan</h3><p>Sistem menghasilkan laporan peminjaman dan statistik buku secara otomatis.</p></div>
  </div>
</section>

<section class="stats" id="informasi">
  <div class="stat"><div class="num">500+</div><div class="lbl">Koleksi Buku</div></div>
  <div class="stat"><div class="num">1000+</div><div class="lbl">Anggota Aktif</div></div>
  <div class="stat"><div class="num">50+</div><div class="lbl">Kategori Buku</div></div>
  <div class="stat"><div class="num">2026</div><div class="lbl">Tahun Berdiri</div></div>
</section>

<footer>
  <div class="footer-grid">
    <div class="footer-info">
      <h3>Kontak Perpustakaan</h3>
      <p><strong>Alamat:</strong><br>Jl. Prof. M. Yamin<br>Pontianak Kota, Kalimantan Barat</p>
      <p><strong>Telepon:</strong> (0561) 8171035</p>
      <p><strong>Email:</strong> perpus@mtsn2pontianak.sch.id</p>
      <br>
      <a href="{{ route('katalog') }}" style="color:#14b8a6;font-size:13px">→ Lihat Katalog Buku</a>
    </div>
    <div class="map">
      <iframe src="https://www.google.com/maps?q=MTsN+2+Pontianak&output=embed"></iframe>
    </div>
  </div>
  <div class="footer-bottom">© 2026 Perpustakaan MTsN 2 Pontianak — Sistem E-Library</div>
</footer>

<script>
document.getElementById('searchBtn').addEventListener('click', function(e) {
  const q = document.getElementById('searchInput').value.trim();
  if(q) { e.preventDefault(); window.location='{{ route("katalog") }}?search='+encodeURIComponent(q); }
});
document.getElementById('searchInput').addEventListener('keydown', function(e) {
  if(e.key === 'Enter') { const q = this.value.trim(); if(q) window.location='{{ route("katalog") }}?search='+encodeURIComponent(q); }
});
</script>
</body>
</html>
