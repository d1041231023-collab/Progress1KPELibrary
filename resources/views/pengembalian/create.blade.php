@extends('layouts.admin')
@section('title','Catat Pengembalian')
@section('breadcrumb','E-Library / Pengembalian / Catat')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>📥 Catat Pengembalian Buku</h3>
    <a href="{{ route('pengembalian.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
  <div style="padding:24px">
    <form method="POST" action="{{ route('pengembalian.store') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label">Pilih Data Peminjaman *</label>
          <select name="peminjaman_id" class="form-control" required>
            <option value="">-- Pilih Peminjaman --</option>
            @foreach($peminjaman as $p)
              <option value="{{ $p->id }}" {{ old('peminjaman_id') == $p->id ? 'selected' : '' }}>
                {{ $p->anggota->nama }} — {{ $p->buku->judul }} (Pinjam: {{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d/m/Y') }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Kembali *</label>
          <input type="date" name="tgl_kembali" class="form-control" value="{{ old('tgl_kembali', date('Y-m-d')) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Denda (Rp)</label>
          <input type="number" name="denda" class="form-control" value="{{ old('denda', 0) }}" min="0">
        </div>
        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label">Catatan</label>
          <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
        </div>
      </div>
      <div style="margin-top:8px">
        <button type="submit" class="btn btn-primary">💾 Simpan Pengembalian</button>
      </div>
    </form>
  </div>
</div>
@endsection
