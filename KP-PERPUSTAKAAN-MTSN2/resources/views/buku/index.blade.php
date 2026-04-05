@extends('layouts.admin')
@section('title','Data Buku')
@section('breadcrumb','E-Library / Data Buku')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>📚 Daftar Buku</h3>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">➕ Tambah Buku</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($buku as $i => $b)
        <tr>
          <td>{{ $buku->firstItem() + $i }}</td>
          <td><strong>{{ $b->judul }}</strong><br><small style="color:#9ca3af">{{ $b->isbn ?? 'Tanpa ISBN' }}</small></td>
          <td>{{ $b->pengarang }}</td>
          <td><span class="badge badge-blue">{{ $b->kategori->nama ?? '-' }}</span></td>
          <td>{{ $b->tahun ?? '-' }}</td>
          <td><span class="badge {{ $b->stok > 0 ? 'badge-green' : 'badge-red' }}">{{ $b->stok }}</span></td>
          <td style="display:flex;gap:6px">
            <a href="{{ route('buku.edit', $b) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
            <form method="POST" action="{{ route('buku.destroy', $b) }}" onsubmit="return confirm('Hapus buku ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:24px">Belum ada buku.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="pagination">{{ $buku->links() }}</div>
</div>
@endsection
