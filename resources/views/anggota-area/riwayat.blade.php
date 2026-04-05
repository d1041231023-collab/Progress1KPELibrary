@extends('layouts.anggota')
@section('title','Riwayat Peminjaman')

@section('content')
<div class="page-header">
  <h1>📋 Riwayat Peminjaman</h1>
  <p>Daftar lengkap buku yang pernah kamu pinjam.</p>
</div>

@if(!$anggota)
  <div class="alert alert-info">ℹ️ Data anggota belum terdaftar. Hubungi petugas perpustakaan.</div>
@else
  <div class="card">
    <div class="card-header">
      <h3>Total {{ $peminjaman->total() }} transaksi</h3>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Harus Kembali</th>
            <th>Tgl Dikembalikan</th>
            <th>Denda</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($peminjaman as $i => $p)
          <tr>
            <td>{{ $peminjaman->firstItem() + $i }}</td>
            <td><strong>{{ $p->buku->judul ?? '-' }}</strong></td>
            <td style="color:#6b7280">{{ $p->buku->pengarang ?? '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d/m/Y') }}</td>
            <td>
              {{ isset($p->tgl_harus_kembali) ? \Carbon\Carbon::parse($p->tgl_harus_kembali)->format('d/m/Y') : \Carbon\Carbon::parse($p->tgl_kembali)->format('d/m/Y') }}
              @if($p->status === 'dipinjam')
                @php
                  $due = isset($p->tgl_harus_kembali)
                    ? \Carbon\Carbon::parse($p->tgl_harus_kembali)
                    : \Carbon\Carbon::parse($p->tgl_kembali);
                  $sisa = now()->diffInDays($due, false);
                @endphp
                @if($sisa < 0)
                  <span class="badge badge-red" style="margin-left:4px">Terlambat {{ abs($sisa) }} hari</span>
                @elseif($sisa <= 2)
                  <span class="badge badge-amber" style="margin-left:4px">{{ $sisa }} hari lagi</span>
                @endif
              @endif
            </td>
            <td>
              {{ $p->pengembalian ? \Carbon\Carbon::parse($p->pengembalian->tgl_kembali)->format('d/m/Y') : '-' }}
            </td>
            <td>
              @if($p->pengembalian && $p->pengembalian->denda > 0)
                <span style="color:#dc2626;font-weight:500">Rp {{ number_format($p->pengembalian->denda,0,',','.') }}</span>
              @else
                <span style="color:#9ca3af">-</span>
              @endif
            </td>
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
          <tr>
            <td colspan="8">
              <div class="empty-state">
                <div class="icon">📭</div>
                <p>Kamu belum pernah meminjam buku.</p>
                <a href="{{ route('katalog') }}" class="btn btn-teal" style="margin-top:12px;display:inline-flex">Lihat Katalog Buku</a>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($peminjaman->hasPages())
      <div class="pagination">{{ $peminjaman->links() }}</div>
    @endif
  </div>
@endif
@endsection
