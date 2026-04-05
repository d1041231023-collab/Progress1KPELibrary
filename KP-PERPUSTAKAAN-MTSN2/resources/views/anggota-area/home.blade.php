@extends('layouts.anggota')
@section('title','Beranda Anggota')

@section('content')
<div class="page-header">
  <h1>Selamat datang, {{ auth()->user()->name }} 👋</h1>
  <p>Berikut ringkasan aktivitas perpustakaan kamu.</p>
</div>

@if(!$anggota)
<div class="alert alert-info">
  ℹ️ Data anggota kamu belum terdaftar. Silakan hubungi petugas perpustakaan untuk mendaftarkan diri.
</div>
@endif

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon teal">📤</div>
    <div>
      <div class="stat-label">Sedang Dipinjam</div>
      <div class="stat-value">{{ $peminjamanAktif }}</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue">📚</div>
    <div>
      <div class="stat-label">Total Pernah Pinjam</div>
      <div class="stat-value">{{ $totalPinjam }}</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber">🏫</div>
    <div>
      <div class="stat-label">Kelas</div>
      <div class="stat-value" style="font-size:15px;padding-top:2px">{{ $anggota->kelas ?? '-' }}</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">

  <div class="card">
    <div class="card-header">
      <h3>📋 Riwayat Peminjaman Terakhir</h3>
      <a href="{{ route('anggota.riwayat') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Judul Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr>
        </thead>
        <tbody>
          @forelse($riwayat as $p)
          <tr>
            <td><strong>{{ $p->buku->judul ?? '-' }}</strong><br><small style="color:#9ca3af">{{ $p->buku->pengarang ?? '' }}</small></td>
            <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d/m/Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d/m/Y') }}</td>
            <td>
              @if($p->status==='dipinjam')
                <span class="badge badge-amber">Dipinjam</span>
              @elseif($p->status==='dikembalikan')
                <span class="badge badge-green">Dikembalikan</span>
              @else
                <span class="badge badge-red">Terlambat</span>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="4" style="text-align:center;color:#9ca3af;padding:28px">Belum ada riwayat peminjaman.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3>⚡ Aksi Cepat</h3></div>
    <div style="padding:16px;display:flex;flex-direction:column;gap:10px">
      <a href="{{ route('katalog') }}"          class="btn btn-teal">🔍 Cari Buku</a>
      <a href="{{ route('anggota.riwayat') }}"  class="btn btn-outline">📋 Riwayat Pinjam</a>
      <a href="{{ route('anggota.profil') }}"   class="btn btn-outline">👤 Profil Saya</a>
    </div>
    <div style="padding:0 16px 16px">
      <div style="background:#f0fdfa;border-radius:8px;padding:12px;font-size:12px;color:#0f766e;line-height:1.6">
        💡 <strong>Info:</strong> Batas peminjaman maksimal 7 hari. Keterlambatan dikenakan denda sesuai ketentuan perpustakaan.
      </div>
    </div>
  </div>

</div>
@endsection
