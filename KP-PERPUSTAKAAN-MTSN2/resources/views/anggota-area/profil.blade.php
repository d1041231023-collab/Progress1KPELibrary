@extends('layouts.anggota')
@section('title','Profil Saya')

@section('content')
<div class="page-header">
  <h1>👤 Profil Saya</h1>
  <p>Informasi akun dan data keanggotaan perpustakaan kamu.</p>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

  {{-- Data akun --}}
  <div class="card">
    <div class="card-header"><h3>🔐 Data Akun</h3></div>
    <div class="profil-card">
      <div class="profil-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
      <div>
        <div class="profil-name">{{ auth()->user()->name }}</div>
        <div class="profil-sub">{{ auth()->user()->email }}</div>
        <span class="badge badge-blue" style="margin-top:6px">Anggota</span>
      </div>
    </div>
    <div class="info-grid">
      <div class="info-item">
        <label>Nama Lengkap</label>
        <p>{{ auth()->user()->name }}</p>
      </div>
      <div class="info-item">
        <label>Email</label>
        <p>{{ auth()->user()->email }}</p>
      </div>
      <div class="info-item">
        <label>Bergabung Sejak</label>
        <p>{{ auth()->user()->created_at->format('d F Y') }}</p>
      </div>
      <div class="info-item">
        <label>Peran</label>
        <p>Anggota Perpustakaan</p>
      </div>
    </div>
  </div>

  {{-- Data keanggotaan --}}
  <div class="card">
    <div class="card-header"><h3>🏫 Data Keanggotaan</h3></div>
    @if($anggota)
    <div class="profil-card">
      <div class="profil-avatar" style="background:#1d4ed8">
        {{ strtoupper(substr($anggota->nama,0,1)) }}
      </div>
      <div>
        <div class="profil-name">{{ $anggota->nama }}</div>
        <div class="profil-sub">{{ $anggota->nis_nip }}</div>
        <span class="badge {{ $anggota->status==='aktif' ? 'badge-green' : 'badge-gray' }}" style="margin-top:6px">
          {{ ucfirst($anggota->status) }}
        </span>
      </div>
    </div>
    <div class="info-grid">
      <div class="info-item">
        <label>NIS / NIP</label>
        <p>{{ $anggota->nis_nip }}</p>
      </div>
      <div class="info-item">
        <label>Jenis Anggota</label>
        <p>{{ ucfirst($anggota->jenis) }}</p>
      </div>
      <div class="info-item">
        <label>Kelas</label>
        <p>{{ $anggota->kelas ?? '-' }}</p>
      </div>
      <div class="info-item">
        <label>No. Telepon</label>
        <p>{{ $anggota->telepon ?? '-' }}</p>
      </div>
    </div>
    @else
    <div class="empty-state">
      <div class="icon">📋</div>
      <p>Data keanggotaan belum terdaftar.<br>Hubungi petugas perpustakaan.</p>
    </div>
    @endif
  </div>

</div>

<div class="card">
  <div class="card-header"><h3>ℹ️ Peraturan Peminjaman</h3></div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px">
      <div style="background:#f0fdfa;border-radius:8px;padding:14px;border-left:3px solid #0f766e">
        <div style="font-weight:600;font-size:13px;color:#0f766e;margin-bottom:4px">Batas Peminjaman</div>
        <div style="font-size:13px;color:#374151">Maksimal 2 buku sekaligus per anggota.</div>
      </div>
      <div style="background:#eff6ff;border-radius:8px;padding:14px;border-left:3px solid #3b82f6">
        <div style="font-weight:600;font-size:13px;color:#1d4ed8;margin-bottom:4px">Durasi Peminjaman</div>
        <div style="font-size:13px;color:#374151">Maksimal 7 hari kalender.</div>
      </div>
      <div style="background:#fff7ed;border-radius:8px;padding:14px;border-left:3px solid #f59e0b">
        <div style="font-weight:600;font-size:13px;color:#d97706;margin-bottom:4px">Denda Keterlambatan</div>
        <div style="font-size:13px;color:#374151">Rp 500 per hari per buku.</div>
      </div>
      <div style="background:#fef2f2;border-radius:8px;padding:14px;border-left:3px solid #ef4444">
        <div style="font-weight:600;font-size:13px;color:#dc2626;margin-bottom:4px">Kehilangan Buku</div>
        <div style="font-size:13px;color:#374151">Wajib mengganti dengan buku yang sama atau sesuai harga.</div>
      </div>
    </div>
  </div>
</div>
@endsection
