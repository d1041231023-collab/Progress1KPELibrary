@extends('layouts.admin')
@section('title','Tamu Pengunjung')
@section('breadcrumb','E-Library / Tamu Pengunjung')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>🧑‍💼 Buku Tamu Pengunjung</h3>
    <a href="{{ route('tamu.create') }}" class="btn btn-primary">➕ Catat Tamu</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Nama</th><th>Instansi</th><th>Keperluan</th><th>Jumlah</th><th>Tgl Kunjungan</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($tamu as $i => $t)
        <tr>
          <td>{{ $tamu->firstItem() + $i }}</td>
          <td><strong>{{ $t->nama }}</strong></td>
          <td>{{ $t->instansi ?? '-' }}</td>
          <td>{{ $t->keperluan }}</td>
          <td><span class="badge badge-blue">{{ $t->jumlah_tamu }} orang</span></td>
          <td>{{ \Carbon\Carbon::parse($t->tgl_kunjungan)->format('d/m/Y H:i') }}</td>
          <td>
            <form method="POST" action="{{ route('tamu.destroy', $t) }}" onsubmit="return confirm('Hapus data tamu ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:24px">Belum ada data tamu.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="pagination">{{ $tamu->links() }}</div>
</div>
@endsection
