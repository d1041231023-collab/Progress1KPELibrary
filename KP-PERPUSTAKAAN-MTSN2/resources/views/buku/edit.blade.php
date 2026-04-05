@extends('layouts.admin')
@section('title','Edit Buku')
@section('breadcrumb','E-Library / Data Buku / Edit')
@section('content')
<div class="card">
  <div class="card-header">
    <h3>✏️ Edit Buku</h3>
    <a href="{{ route('buku.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
  <div style="padding:24px">
    <form method="POST" action="{{ route('buku.update', $buku) }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Judul Buku *</label>
          <input type="text" name="judul" class="form-control {{ $errors->has('judul') ? 'is-invalid' : '' }}" value="{{ old('judul', $buku->judul) }}" required>
          @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Pengarang *</label>
          <input type="text" name="pengarang" class="form-control" value="{{ old('pengarang', $buku->pengarang) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Kategori *</label>
          <select name="kategori_id" class="form-control" required>
            @foreach($kategori as $k)
              <option value="{{ $k->id }}" {{ old('kategori_id', $buku->kategori_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">ISBN</label>
          <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $buku->isbn) }}">
        </div>
        <div class="form-group">
          <label class="form-label">Penerbit</label>
          <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $buku->penerbit) }}">
        </div>
        <div class="form-group">
          <label class="form-label">Tahun Terbit</label>
          <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $buku->tahun) }}" min="1900" max="{{ date('Y') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Stok *</label>
          <input type="number" name="stok" class="form-control" value="{{ old('stok', $buku->stok) }}" min="0" required>
        </div>
        <div class="form-group">
          <label class="form-label">Ganti Sampul</label>
          <input type="file" name="sampul" class="form-control" accept="image/*">
        </div>
      </div>
      <div style="margin-top:8px">
        <button type="submit" class="btn btn-primary">💾 Perbarui Buku</button>
      </div>
    </form>
  </div>
</div>
@endsection
