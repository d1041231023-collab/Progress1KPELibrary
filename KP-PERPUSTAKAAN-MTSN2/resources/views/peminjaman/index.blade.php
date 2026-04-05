@extends('layouts.admin')
@section('title','Peminjaman')
@section('breadcrumb','E-Library / Peminjaman')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>📤 Data Peminjaman</h3>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">➕ Catat Peminjaman</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($peminjaman as $i => $p)
        <tr>
          <td>{{ $peminjaman->firstItem() + $i }}</td>
          <td>{{ $p->anggota->nama ?? '-' }}</td>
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
          <td>
            <form method="POST" action="{{ route('peminjaman.destroy', $p) }}" onsubmit="return confirm('Hapus data ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:24px">Belum ada data peminjaman.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="pagination">{{ $peminjaman->links() }}</div>
</div>
@endsection
