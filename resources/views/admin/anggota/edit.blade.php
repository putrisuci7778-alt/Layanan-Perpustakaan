@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="m-0 fw-bold text-success">EDIT DATA ANGGOTA</h6>
    </div>
    <div class="card-body p-4">
        {{-- Action mengarah ke route update dengan ID anggota --}}
        <form action="/anggota/update/{{ $anggota->id_anggota }}" method="POST">
            @csrf
            {{-- Tambahkan @method('PUT') jika di route kamu menggunakan method PUT --}}

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">NISN / NIP</label>
                    <input type="text" name="nis" class="form-control" value="{{ $anggota->nis }}" placeholder="Contoh: 2024001">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_anggota" class="form-control" value="{{ $anggota->nama_anggota }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" {{ $anggota->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $anggota->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Kelas / Jabatan</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        
                        <optgroup label="Siswa Kelas 7">
                            @foreach(['7A', '7B', '7C', '7D'] as $kls)
                                <option value="{{ $kls }}" {{ $anggota->kelas == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                            @endforeach
                        </optgroup>

                        <optgroup label="Siswa Kelas 8">
                            @foreach(['8A', '8B', '8C', '8D'] as $kls)
                                <option value="{{ $kls }}" {{ $anggota->kelas == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                            @endforeach
                        </optgroup>

                        <optgroup label="Siswa Kelas 9">
                            @foreach(['9A', '9B', '9C', '9D'] as $kls)
                                <option value="{{ $kls }}" {{ $anggota->kelas == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                            @endforeach
                        </optgroup>

                        <optgroup label="Tenaga Pengajar & Staff">
                            <option value="Guru" {{ $anggota->kelas == 'Guru' ? 'selected' : '' }}>Guru</option>
                            <option value="Lainnya" {{ $anggota->kelas == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </optgroup>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Umur</label>
                    <input type="number" name="umur" class="form-control" value="{{ $anggota->umur }}">
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-bold">No. Telepon / WA</label>
                    <input type="text" name="no_telepon" class="form-control" value="{{ $anggota->no_telepon }}" placeholder="08xxxx">
                </div>
            </div>

            <div class="mt-4 border-top pt-3 text-end">
                <a href="/anggota" class="btn btn-light px-4 rounded-0">Batal</a>
                <button type="submit" class="btn btn-success px-4 rounded-0">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection