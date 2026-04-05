@extends('layouts.admin')
@section('title','Edit Anggota')
@section('breadcrumb','E-Library / Data Anggota / Edit')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>✏️ Edit Anggota</h3>
    <a href="{{ route('anggota.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
  <div style="padding:24px">
    <form method="POST" action="{{ route('anggota.update', $anggota) }}">
      @csrf @method('PUT')
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">NIS / NIP *</label>
          <input type="text" name="nis_nip" class="form-control" value="{{ old('nis_nip', $anggota->nis_nip) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Lengkap *</label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama', $anggota->nama) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Jenis Anggota *</label>
          <select name="jenis" class="form-control" required>
            <option value="siswa" {{ old('jenis', $anggota->jenis) == 'siswa' ? 'selected' : '' }}>Siswa</option>
            <option value="guru"  {{ old('jenis', $anggota->jenis) == 'guru'  ? 'selected' : '' }}>Guru</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Kelas</label>
          <input type="text" name="kelas" class="form-control" value="{{ old('kelas', $anggota->kelas) }}">
        </div>
        <div class="form-group">
          <label class="form-label">No. Telepon</label>
          <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $anggota->telepon) }}">
        </div>
        <div class="form-group">
          <label class="form-label">Status *</label>
          <select name="status" class="form-control" required>
            <option value="aktif"    {{ old('status', $anggota->status) == 'aktif'    ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ old('status', $anggota->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
          </select>
        </div>
      </div>
      <div style="margin-top:8px">
        <button type="submit" class="btn btn-primary">💾 Perbarui Anggota</button>
      </div>
    </form>
  </div>
</div>
@endsection
