@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="m-0 fw-bold text-success">TAMBAH BUKU BARU</h6>
    </div>

    @if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
    <div class="card-body p-4">
        <form action="/buku/store" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label fw-bold">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="col-md-6">
    <label class="form-label fw-bold">Pengarang</label>
    <input type="text" name="pengarang"
           class="form-control @error('pengarang') is-invalid @enderror"
           value="{{ old('pengarang') }}" required>
    @error('pengarang')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="col-md-6">
    <label class="form-label fw-bold">Penerbit</label>
    <input type="text" name="penerbit"
           class="form-control @error('penerbit') is-invalid @enderror"
           value="{{ old('penerbit') }}" required>
    @error('penerbit')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="col-md-6">
    <label class="form-label fw-bold">ISBN</label>
    <input type="text" name="isbn"
           class="form-control @error('isbn') is-invalid @enderror"
           value="{{ old('isbn') }}" required>
    @error('isbn')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="col-md-6">
    <label class="form-label fw-bold">Kategori</label>
    <select name="kategori"
            class="form-select @error('kategori') is-invalid @enderror"
            required>
        <option value="">-- Pilih Kategori --</option>
        <option value="Buku Pelajaran">Buku Pelajaran</option>
        <option value="Buku Cerita / Fiksi">Buku Cerita / Fiksi</option>
        <option value="Buku Referensi">Buku Referensi</option>
        <option value="Buku Pengetahuan Umum">Buku Pengetahuan Umum</option>
    </select>
    @error('kategori')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
                <div class="col-md-12">
                    <label class="form-label fw-bold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Jumlah Stok</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>
            </div>
            <div class="mt-4 border-top pt-3 text-end">
                <a href="/buku" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-success px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection