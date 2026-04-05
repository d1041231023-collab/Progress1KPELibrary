@extends('layouts.admin')
@section('title','Tambah Anggota')
@section('breadcrumb','E-Library / Data Anggota / Tambah')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>➕ Tambah Anggota Baru</h3>
    <a href="{{ route('anggota.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
  <div style="padding:24px">
    <form method="POST" action="{{ route('anggota.store') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">NIS / NIP *</label>
          <input type="text" name="nis_nip" class="form-control {{ $errors->has('nis_nip') ? 'is-invalid' : '' }}" value="{{ old('nis_nip') }}" required>
          @error('nis_nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Nama Lengkap *</label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Jenis Anggota *</label>
          <select name="jenis" class="form-control" required>
            <option value="">-- Pilih --</option>
            <option value="siswa" {{ old('jenis') == 'siswa' ? 'selected' : '' }}>Siswa</option>
            <option value="guru"  {{ old('jenis') == 'guru'  ? 'selected' : '' }}>Guru</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Kelas (Khusus Siswa)</label>
          <input type="text" name="kelas" class="form-control" value="{{ old('kelas') }}" placeholder="Contoh: VII A">
        </div>
        <div class="form-group">
          <label class="form-label">No. Telepon</label>
          <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Status *</label>
          <select name="status" class="form-control" required>
            <option value="aktif"    {{ old('status', 'aktif') == 'aktif'    ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
          </select>
        </div>
      </div>
      <div style="margin-top:8px">
        <button type="submit" class="btn btn-primary">💾 Simpan Anggota</button>
      </div>
    </form>
  </div>
</div>
@endsection
