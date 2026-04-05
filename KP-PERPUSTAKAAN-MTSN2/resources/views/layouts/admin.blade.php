<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Admin') — E-Library MTsN 2 Pontianak</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
:root{--teal:#0f766e;--teal-light:#14b8a6;--dark:#111827;--gray:#f5f7f8;--text:#374151;--border:#e5e7eb}
body{display:flex;min-height:100vh;background:var(--gray);color:var(--text)}

/* SIDEBAR */
.sidebar{width:240px;min-height:100vh;background:var(--dark);display:flex;flex-direction:column;position:fixed;left:0;top:0;z-index:100}
.sidebar-brand{padding:22px 20px;border-bottom:1px solid rgba(255,255,255,.08)}
.sidebar-brand h2{color:var(--teal-light);font-size:14px;font-weight:600;line-height:1.4}
.sidebar-brand span{color:rgba(255,255,255,.4);font-size:11px}
.sidebar-nav{padding:16px 0;flex:1}
.sidebar-nav a{display:flex;align-items:center;gap:10px;padding:11px 20px;color:rgba(255,255,255,.65);text-decoration:none;font-size:13px;transition:.2s}
.sidebar-nav a:hover,.sidebar-nav a.active{color:#fff;background:rgba(20,184,166,.15);border-right:3px solid var(--teal-light)}
.sidebar-nav .nav-icon{width:18px;text-align:center;font-size:14px}
.sidebar-section{padding:8px 20px 4px;color:rgba(255,255,255,.25);font-size:10px;text-transform:uppercase;letter-spacing:.8px;margin-top:8px}
.sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.08)}
.sidebar-footer .user-info{display:flex;align-items:center;gap:10px;margin-bottom:12px}
.sidebar-footer .avatar{width:34px;height:34px;border-radius:50%;background:var(--teal);display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;font-weight:600}
.sidebar-footer .user-name{font-size:12px;color:#fff;font-weight:500}
.sidebar-footer .user-role{font-size:10px;color:rgba(255,255,255,.4)}
.btn-logout{width:100%;padding:8px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.65);border-radius:7px;font-size:12px;cursor:pointer;transition:.2s}
.btn-logout:hover{background:rgba(239,68,68,.15);border-color:rgba(239,68,68,.3);color:#fca5a5}

/* MAIN */
.main{margin-left:240px;flex:1;display:flex;flex-direction:column;min-width:0}
.topbar{background:#fff;padding:16px 28px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border)}
.topbar h1{font-size:17px;font-weight:600;color:var(--dark)}
.topbar .breadcrumb{font-size:12px;color:#9ca3af}
.content{padding:24px 28px;flex:1}

/* CARDS */
.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:#fff;border-radius:12px;padding:20px;border:1px solid var(--border);display:flex;align-items:center;gap:16px}
.stat-icon{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px}
.stat-icon.teal{background:#f0fdfa;color:var(--teal)}
.stat-icon.blue{background:#eff6ff;color:#3b82f6}
.stat-icon.amber{background:#fffbeb;color:#f59e0b}
.stat-icon.purple{background:#faf5ff;color:#8b5cf6}
.stat-label{font-size:12px;color:#6b7280;margin-bottom:3px}
.stat-value{font-size:22px;font-weight:700;color:var(--dark)}

/* TABLE */
.card{background:#fff;border-radius:12px;border:1px solid var(--border);overflow:hidden;margin-bottom:20px}
.card-header{padding:16px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border)}
.card-header h3{font-size:14px;font-weight:600;color:var(--dark)}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th{background:#f9fafb;padding:11px 16px;text-align:left;font-size:12px;font-weight:600;color:#6b7280;border-bottom:1px solid var(--border)}
td{padding:12px 16px;font-size:13px;border-bottom:1px solid #f3f4f6}
tr:last-child td{border-bottom:none}
tr:hover td{background:#fafafa}

/* BADGES */
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
.badge-green{background:#dcfce7;color:#16a34a}
.badge-red{background:#fee2e2;color:#dc2626}
.badge-amber{background:#fef3c7;color:#d97706}
.badge-blue{background:#dbeafe;color:#2563eb}
.badge-gray{background:#f3f4f6;color:#6b7280}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;border:none;transition:.2s}
.btn-primary{background:var(--dark);color:#fff}
.btn-primary:hover{background:#1f2937}
.btn-teal{background:var(--teal);color:#fff}
.btn-teal:hover{background:var(--teal-light)}
.btn-sm{padding:6px 12px;font-size:12px}
.btn-danger{background:#fee2e2;color:#dc2626;border:1px solid #fecaca}
.btn-danger:hover{background:#fecaca}
.btn-warning{background:#fef3c7;color:#d97706;border:1px solid #fde68a}
.btn-warning:hover{background:#fde68a}
.btn-outline{background:#fff;color:var(--dark);border:1px solid var(--border)}
.btn-outline:hover{background:#f9fafb}

/* FORM */
.form-group{margin-bottom:16px}
.form-label{display:block;font-size:13px;font-weight:500;color:var(--dark);margin-bottom:6px}
.form-control{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:13px;font-family:'Poppins',sans-serif;transition:.2s;color:var(--dark)}
.form-control:focus{outline:none;border-color:var(--teal-light);box-shadow:0 0 0 3px rgba(20,184,166,.1)}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.invalid-feedback{color:#dc2626;font-size:12px;margin-top:4px}
.is-invalid{border-color:#dc2626}

/* ALERT */
.alert{padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:20px}
.alert-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
.alert-danger{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}

/* PAGINATION */
.pagination{display:flex;gap:4px;margin-top:16px;padding:0 20px 16px}
.pagination a,.pagination span{padding:6px 12px;border-radius:6px;font-size:13px;text-decoration:none;border:1px solid var(--border);color:var(--text)}
.pagination .active span{background:var(--dark);color:#fff;border-color:var(--dark)}

@media(max-width:768px){.sidebar{width:200px}.main{margin-left:200px}.form-grid{grid-template-columns:1fr}}
</style>
@stack('styles')
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-brand">
    <h2>📚 E-Library</h2>
    <span>MTsN 2 Pontianak</span>
  </div>
  <nav class="sidebar-nav">
    <div class="sidebar-section">Menu Utama</div>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <span class="nav-icon">🏠</span> Dashboard
    </a>
    <div class="sidebar-section">Perpustakaan</div>
    <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
      <span class="nav-icon">📖</span> Data Buku
    </a>
    <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') ? 'active' : '' }}">
      <span class="nav-icon">🔍</span> Katalog Publik
    </a>
    <div class="sidebar-section">Anggota & Sirkulasi</div>
    <a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
      <span class="nav-icon">👥</span> Data Anggota
    </a>
    <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
      <span class="nav-icon">📤</span> Peminjaman
    </a>
    <a href="{{ route('pengembalian.index') }}" class="{{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
      <span class="nav-icon">📥</span> Pengembalian
    </a>
    <div class="sidebar-section">Lainnya</div>
    <a href="{{ route('tamu.index') }}" class="{{ request()->routeIs('tamu.*') ? 'active' : '' }}">
      <span class="nav-icon">🧑‍💼</span> Tamu Pengunjung
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="user-info">
      <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div>
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-role">Administrator</div>
      </div>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn-logout">🚪 Keluar</button>
    </form>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <div>
      <h1>@yield('title', 'Dashboard')</h1>
      <div class="breadcrumb">@yield('breadcrumb', 'E-Library / Dashboard')</div>
    </div>
    <div style="font-size:12px;color:#6b7280">{{ now()->isoFormat('dddd, D MMMM Y') }}</div>
  </div>
  <div class="content">
    @if(session('success'))
      <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger">
        @foreach($errors->all() as $e) <div>⚠️ {{ $e }}</div> @endforeach
      </div>
    @endif
    @yield('content')
  </div>
</main>
</body>
</html>
