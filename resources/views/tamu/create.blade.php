@extends('layouts.admin')
@section('title','Catat Tamu')
@section('breadcrumb','E-Library / Tamu Pengunjung / Catat')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>🧑‍💼 Catat Tamu Pengunjung</h3>
    <a href="{{ route('tamu.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
  <div style="padding:24px">
    <form method="POST" action="{{ route('tamu.store') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Nama Tamu *</label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Instansi / Asal</label>
          <input type="text" name="instansi" class="form-control" value="{{ old('instansi') }}" placeholder="Contoh: MTsN 2 Pontianak">
        </div>
        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label">Keperluan *</label>
          <input type="text" name="keperluan" class="form-control" value="{{ old('keperluan') }}" required placeholder="Contoh: Membaca buku referensi">
        </div>
        <div class="form-group">
          <label class="form-label">Jumlah Tamu *</label>
          <input type="number" name="jumlah_tamu" class="form-control" value="{{ old('jumlah_tamu', 1) }}" min="1" required>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal & Waktu Kunjungan *</label>
          <input type="datetime-local" name="tgl_kunjungan" class="form-control" value="{{ old('tgl_kunjungan', now()->format('Y-m-d\TH:i')) }}" required>
        </div>
      </div>
      <div style="margin-top:8px">
        <button type="submit" class="btn btn-primary">💾 Simpan Data Tamu</button>
      </div>
    </form>
  </div>
</div>
@endsection
