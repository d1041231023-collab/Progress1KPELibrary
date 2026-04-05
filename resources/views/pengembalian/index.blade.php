@extends('layouts.admin')
@section('title','Pengembalian')
@section('breadcrumb','E-Library / Pengembalian')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>📥 Data Pengembalian</h3>
    <a href="{{ route('pengembalian.create') }}" class="btn btn-primary">➕ Catat Pengembalian</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Anggota</th><th>Buku</th><th>Tgl Kembali</th><th>Denda</th><th>Catatan</th></tr>
      </thead>
      <tbody>
        @forelse($pengembalian as $i => $p)
        <tr>
          <td>{{ $pengembalian->firstItem() + $i }}</td>
          <td>{{ $p->peminjaman->anggota->nama ?? '-' }}</td>
          <td>{{ $p->peminjaman->buku->judul ?? '-' }}</td>
          <td>{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d/m/Y') }}</td>
          <td>{{ $p->denda > 0 ? 'Rp '.number_format($p->denda,0,',','.') : '-' }}</td>
          <td>{{ $p->catatan ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:24px">Belum ada data pengembalian.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="pagination">{{ $pengembalian->links() }}</div>
</div>
@endsection
