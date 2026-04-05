<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title','Area Anggota') — E-Library MTsN 2 Pontianak</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
:root{--teal:#0f766e;--teal-light:#14b8a6;--dark:#111827;--gray:#f5f7f8;--text:#374151;--border:#e5e7eb}
body{background:var(--gray);color:var(--text);min-height:100vh}

/* TOPBAR */
.topbar{background:var(--dark);padding:0 40px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100}
.topbar-brand{color:var(--teal-light);font-weight:600;font-size:16px;text-decoration:none}
.topbar-nav{display:flex;align-items:center;gap:4px}
.topbar-nav a{color:rgba(255,255,255,.65);text-decoration:none;font-size:13px;padding:8px 14px;border-radius:7px;transition:.2s}
.topbar-nav a:hover,.topbar-nav a.active{color:#fff;background:rgba(255,255,255,.08)}
.topbar-nav a.active{color:var(--teal-light)}
.topbar-right{display:flex;align-items:center;gap:12px}
.user-chip{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:5px 12px 5px 5px}
.user-avatar{width:28px;height:28px;border-radius:50%;background:var(--teal);display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:600}
.user-name{font-size:12px;color:rgba(255,255,255,.8)}
.btn-logout{background:transparent;border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.6);padding:6px 12px;border-radius:7px;font-size:12px;cursor:pointer;transition:.2s}
.btn-logout:hover{background:rgba(239,68,68,.15);border-color:rgba(239,68,68,.3);color:#fca5a5}

/* MAIN */
.main{max-width:1100px;margin:0 auto;padding:28px 24px}
.page-header{margin-bottom:24px}
.page-header h1{font-size:20px;font-weight:600;color:var(--dark)}
.page-header p{font-size:13px;color:#6b7280;margin-top:3px}

/* CARDS */
.card{background:#fff;border-radius:12px;border:1px solid var(--border);overflow:hidden;margin-bottom:20px}
.card-header{padding:16px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border)}
.card-header h3{font-size:14px;font-weight:600;color:var(--dark)}
.card-body{padding:20px}

/* STAT */
.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:22px}
.stat-card{background:#fff;border-radius:12px;padding:18px;border:1px solid var(--border);display:flex;align-items:center;gap:14px}
.stat-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px}
.stat-icon.teal{background:#f0fdfa;color:var(--teal)}
.stat-icon.blue{background:#eff6ff;color:#3b82f6}
.stat-icon.amber{background:#fffbeb;color:#f59e0b}
.stat-label{font-size:12px;color:#6b7280;margin-bottom:2px}
.stat-value{font-size:20px;font-weight:700;color:var(--dark)}

/* TABLE */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th{background:#f9fafb;padding:10px 16px;text-align:left;font-size:12px;font-weight:600;color:#6b7280;border-bottom:1px solid var(--border)}
td{padding:12px 16px;font-size:13px;border-bottom:1px solid #f3f4f6;color:var(--text)}
tr:last-child td{border-bottom:none}
tr:hover td{background:#fafafa}

/* BADGE */
.badge{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
.badge-green{background:#dcfce7;color:#16a34a}
.badge-amber{background:#fef3c7;color:#d97706}
.badge-red{background:#fee2e2;color:#dc2626}
.badge-blue{background:#dbeafe;color:#2563eb}
.badge-gray{background:#f3f4f6;color:#6b7280}

/* BTN */
.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;border:none;transition:.2s}
.btn-teal{background:var(--teal);color:#fff}
.btn-teal:hover{background:var(--teal-light)}
.btn-outline{background:#fff;color:var(--dark);border:1px solid var(--border)}
.btn-outline:hover{background:#f9fafb}
.btn-sm{padding:6px 12px;font-size:12px}

/* ALERT */
.alert{padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:18px}
.alert-info{background:#eff6ff;color:#1e40af;border:1px solid #bfdbfe}

/* EMPTY */
.empty-state{text-align:center;padding:48px 20px;color:#9ca3af}
.empty-state .icon{font-size:40px;margin-bottom:12px}
.empty-state p{font-size:14px}

/* PAGINATION */
.pagination{display:flex;gap:4px;margin-top:14px;padding:0 20px 16px}
.pagination a,.pagination span{padding:6px 12px;border-radius:6px;font-size:13px;text-decoration:none;border:1px solid var(--border);color:var(--text)}
.pagination .active span{background:var(--dark);color:#fff;border-color:var(--dark)}

/* PROFIL */
.profil-card{display:flex;align-items:center;gap:20px;padding:24px;border-bottom:1px solid var(--border)}
.profil-avatar{width:72px;height:72px;border-radius:50%;background:var(--teal);display:flex;align-items:center;justify-content:center;color:#fff;font-size:28px;font-weight:600;flex-shrink:0}
.profil-name{font-size:18px;font-weight:600;color:var(--dark)}
.profil-sub{font-size:13px;color:#6b7280;margin-top:3px}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;padding:20px}
.info-item label{font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px}
.info-item p{font-size:14px;color:var(--dark)}

@media(max-width:640px){.topbar{padding:0 16px}.topbar-nav a{padding:6px 10px;font-size:12px}.main{padding:20px 14px}.info-grid{grid-template-columns:1fr}}
</style>
</head>
<body>

<nav class="topbar">
  <a href="{{ route('anggota.home') }}" class="topbar-brand">📚 E-Library MTsN 2 Pontianak</a>
  <div class="topbar-nav">
    <a href="{{ route('anggota.home') }}"    class="{{ request()->routeIs('anggota.home')     ? 'active' : '' }}">Beranda</a>
    <a href="{{ route('katalog') }}"                                                           >Katalog Buku</a>
    <a href="{{ route('anggota.riwayat') }}" class="{{ request()->routeIs('anggota.riwayat') ? 'active' : '' }}">Riwayat Pinjam</a>
    <a href="{{ route('anggota.profil') }}"  class="{{ request()->routeIs('anggota.profil')  ? 'active' : '' }}">Profil Saya</a>
  </div>
  <div class="topbar-right">
    <div class="user-chip">
      <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
      <span class="user-name">{{ auth()->user()->name }}</span>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn-logout">Keluar</button>
    </form>
  </div>
</nav>

<div class="main">
  @if(session('success'))
    <div class="alert alert-info">{{ session('success') }}</div>
  @endif
  @yield('content')
</div>

</body>
</html>
