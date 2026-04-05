@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb', 'E-Library / Dashboard')
@section('content')

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon teal">📚</div>
    <div>
      <div class="stat-label">Total Buku</div>
      <div class="stat-value">{{ $totalBuku }}</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue">👥</div>
    <div>
      <div class="stat-label">Anggota Aktif</div>
      <div class="stat-value">{{ $totalAnggota }}</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber">📤</div>
    <div>
      <div class="stat-label">Sedang Dipinjam</div>
      <div class="stat-value">{{ $peminjamanAktif }}</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple">🧑‍💼</div>
    <div>
      <div class="stat-label">Tamu Hari Ini</div>
      <div class="stat-value">{{ $tamuHariIni }}</div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>📋 Peminjaman Terbaru</h3>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Anggota</th>
          <th>Buku</th>
          <th>Tgl Pinjam</th>
          <th>Tgl Kembali</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($peminjamanTerbaru as $i => $p)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><strong>{{ $p->anggota->nama ?? '-' }}</strong><br><small style="color:#9ca3af">{{ $p->anggota->nis_nip ?? '' }}</small></td>
          <td>{{ $p->buku->judul ?? '-' }}</td>
          <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d/m/Y') }}</td>
          <td>{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d/m/Y') }}</td>
          <td>
            @if($p->status === 'dipinjam')
              <span class="badge badge-amber">Dipinjam</span>
            @elseif($p->status === 'dikembalikan')
              <span class="badge badge-green">Dikembalikan</span>
            @else
              <span class="badge badge-red">Terlambat</span>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;color:#9ca3af;padding:32px">Belum ada data peminjaman.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
  <div class="card">
    <div class="card-header">
      <h3>🔗 Akses Cepat</h3>
    </div>
    <div style="padding:16px;display:flex;flex-direction:column;gap:10px">
      <a href="{{ route('buku.create') }}" class="btn btn-teal">➕ Tambah Buku Baru</a>
      <a href="{{ route('anggota.create') }}" class="btn btn-outline">➕ Tambah Anggota</a>
      <a href="{{ route('peminjaman.create') }}" class="btn btn-outline">📤 Catat Peminjaman</a>
      <a href="{{ route('pengembalian.create') }}" class="btn btn-outline">📥 Catat Pengembalian</a>
      <a href="{{ route('tamu.create') }}" class="btn btn-outline">🧑‍💼 Catat Tamu</a>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <h3>ℹ️ Info Sistem</h3>
    </div>
    <div style="padding:16px;font-size:13px;color:#6b7280;line-height:2">
      <div>📌 <strong>Sistem</strong>: E-Library MTsN 2 Pontianak</div>
      <div>🏫 <strong>Institusi</strong>: MTs Negeri 2 Pontianak</div>
      <div>🛠️ <strong>Teknologi</strong>: Laravel 12 + SQLite</div>
      <div>📅 <strong>Versi</strong>: 1.0.0 — 2026</div>
      <div style="margin-top:12px;padding:10px;background:#f0fdfa;border-radius:8px;color:#0f766e">
        ✅ Sistem berjalan normal
      </div>
    </div>
  </div>
</div>

@endsection
