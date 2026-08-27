@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="m-0 fw-bold text-success">EDIT DATA BUKU</h6>
    </div>
    <div class="card-body p-4">
        {{-- Pastikan action mengarah ke route update kamu --}}
        <form action="/buku/update/{{ $buku->id_buku }}" method="POST">
            @csrf
            {{-- Tambahkan @method('PUT') jika di route kamu menggunakan Route::put --}}
            {{-- @method('PUT') --}}

            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label fw-bold">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" value="{{ $buku->pengarang }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" value="{{ $buku->penerbit }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">ISBN</label>
                    <input type="text" name="isbn" class="form-control" value="{{ $buku->isbn }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="Buku Pelajaran" {{ $buku->kategori == 'Buku Pelajaran' ? 'selected' : '' }}>Buku Pelajaran</option>
                        <option value="Buku Cerita / Fiksi" {{ $buku->kategori == 'Buku Cerita / Fiksi' ? 'selected' : '' }}>Buku Cerita / Fiksi</option>
                        <option value="Buku Referensi" {{ $buku->kategori == 'Buku Referensi' ? 'selected' : '' }}>Buku Referensi</option>
                        <option value="Buku Pengetahuan Umum" {{ $buku->kategori == 'Buku Pengetahuan Umum' ? 'selected' : '' }}>Buku Pengetahuan Umum</option>
                    </select>
                </div>
                
                <div class="col-md-12">
                    <label class="form-label fw-bold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ $buku->deskripsi }}</textarea>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">Jumlah Stok</label>
                    <input type="number" name="jumlah" class="form-control" min="0" value="{{ $buku->jumlah }}" required>
                </div>
            </div>

            <div class="mt-4 border-top pt-3 text-end">
                <a href="/buku" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-success px-4">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection