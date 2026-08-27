@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-success">TAMBAH ANGGOTA BARU</h6>
    </div>
    <div class="card-body p-4">
        <form action="/anggota/store" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">NISN / NIP</label>
                    <input type="text" name="nis" class="form-control" placeholder="Contoh: 2024001">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_anggota" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Kelas / Jabatan</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <optgroup label="Siswa Kelas 7">
                            <option value="7A">7A</option>
                            <option value="7B">7B</option>
                            <option value="7C">7C</option>
                            <option value="7D">7D</option>
                        </optgroup>
                        <optgroup label="Siswa Kelas 8">
                            <option value="8A">8A</option>
                            <option value="8B">8B</option>
                            <option value="8C">8C</option>
                            <option value="8D">8D</option>
                        </optgroup>
                        <optgroup label="Siswa Kelas 9">
                            <option value="9A">9A</option>
                            <option value="9B">9B</option>
                            <option value="9C">9C</option>
                            <option value="9D">9D</option>
                        </optgroup>
                        </optgroup>
                        </optgroup>
                        <optgroup label="Tenaga Pengajar">
                            <option value="Guru">Guru</option>
                            <option value="Staf">Lainnya</option>
                        </optgroup>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Umur</label>
                    <input type="number" name="umur" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-bold">No. Telepon / WA</label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="08xxxx">
                </div>
            </div>
            <div class="mt-4 border-top pt-3 text-end">
                <a href="/anggota" class="btn btn-light px-4 rounded-0">Batal</a>
                <button type="submit" class="btn btn-success px-4 rounded-0">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection