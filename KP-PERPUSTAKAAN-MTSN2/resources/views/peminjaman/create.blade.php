@extends('layouts.admin')
@section('title','Catat Peminjaman')
@section('breadcrumb','E-Library / Peminjaman / Catat')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>📤 Catat Peminjaman Baru</h3>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
  <div style="padding:24px">
    <form method="POST" action="{{ route('peminjaman.store') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Anggota *</label>
          <select name="anggota_id" class="form-control" required>
            <option value="">-- Pilih Anggota --</option>
            @foreach($anggota as $a)
              <option value="{{ $a->id }}" {{ old('anggota_id') == $a->id ? 'selected' : '' }}>{{ $a->nama }} ({{ $a->nis_nip }})</option>
            @endforeach
          </select>
          @error('anggota_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Buku *</label>
          <select name="buku_id" class="form-control" required>
            <option value="">-- Pilih Buku --</option>
            @foreach($buku as $b)
              <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>{{ $b->judul }} (Stok: {{ $b->stok }})</option>
            @endforeach
          </select>
          @error('buku_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Pinjam *</label>
          <input type="date" name="tgl_pinjam" class="form-control" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Kembali *</label>
          <input type="date" name="tgl_kembali" class="form-control" value="{{ old('tgl_kembali') }}" required>
        </div>
      </div>
      <div style="margin-top:8px">
        <button type="submit" class="btn btn-primary">💾 Simpan Peminjaman</button>
      </div>
    </form>
  </div>
</div>
@endsection
