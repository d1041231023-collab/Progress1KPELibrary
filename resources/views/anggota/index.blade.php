@extends('layouts.admin')
@section('title','Data Anggota')
@section('breadcrumb','E-Library / Data Anggota')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>👥 Daftar Anggota</h3>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">➕ Tambah Anggota</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>NIS/NIP</th><th>Nama</th><th>Jenis</th><th>Kelas</th><th>Telepon</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($anggota as $i => $a)
        <tr>
          <td>{{ $anggota->firstItem() + $i }}</td>
          <td>{{ $a->nis_nip }}</td>
          <td><strong>{{ $a->nama }}</strong></td>
          <td><span class="badge {{ $a->jenis === 'siswa' ? 'badge-blue' : 'badge-purple' }}">{{ ucfirst($a->jenis) }}</span></td>
          <td>{{ $a->kelas ?? '-' }}</td>
          <td>{{ $a->telepon ?? '-' }}</td>
          <td><span class="badge {{ $a->status === 'aktif' ? 'badge-green' : 'badge-gray' }}">{{ ucfirst($a->status) }}</span></td>
          <td style="display:flex;gap:6px">
            <a href="{{ route('anggota.edit', $a) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
            <form method="POST" action="{{ route('anggota.destroy', $a) }}" onsubmit="return confirm('Hapus anggota ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:24px">Belum ada anggota.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="pagination">{{ $anggota->links() }}</div>
</div>
@endsection
