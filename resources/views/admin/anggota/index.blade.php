@extends('layouts.admin')

@section('content')

<style>
    .table-custom { 
        width: 100%; 
        border-collapse: collapse; 
        border: 1px solid #dee2e6; 
    }

    .table-custom th { 
        background-color: #f8f9fa !important;
        color: #000;
        font-weight: 700; 
        padding: 12px 15px; 
        border: 1px solid #dee2e6 !important;
        font-size: 14px;
    }

    .table-custom td { 
        padding: 15px; 
        border: 1px solid #dee2e6; 
        vertical-align: middle;
        font-size: 14px;
    }

    .table-custom tr:hover { 
        background-color: #f1f8f5; 
    }

    .search-box {
        width: 250px;
    }

    .filter-box {
        width: 180px;
    }
</style>

<div class="card border-0 shadow-sm">

    {{-- HEADER (JUDUL + SEARCH + FILTER POJOK KANAN) --}}
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-success">
            <i class="bi bi-people me-2"></i>DATA ANGGOTA PERPUSTAKAAN
        </h6>

        <div class="d-flex gap-2">
            <select id="filterKelas" class="form-select form-select-sm filter-box">
                <option value="">Semua Kelas/Jabatan</option>
                <option value="7A">7A</option>
                <option value="7B">7B</option>
                <option value="7C">7C</option>
                <option value="7D">7D</option>
                <option value="8A">8A</option>
                <option value="8B">8B</option>
                <option value="8C">8C</option>
                <option value="8D">8D</option>
                <option value="9A">9A</option>
                <option value="9B">9B</option>
                <option value="9C">9C</option>
                <option value="9D">9D</option>
                <option value="GURU">GURU</option>
                <option value="LAINNYA">LAINNYA</option>
            </select>

            <div class="input-group input-group-sm search-box">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari anggota...">
                <button class="btn btn-success" type="button">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- TOMBOL TAMBAH (Garis border-bottom dihapus agar konsisten) --}}
    <div class="px-3 py-2 ">
        <a href="/anggota/create" class="btn btn-success btn-sm rounded-0">
            <i class="bi bi-plus-lg me-1"></i> Tambah Anggota
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card-body pt-0">
        <div class="table-responsive">
            <table class="table-custom" id="anggotaTable">

                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>NISN / NIP</th>
                        <th>Nama Lengkap</th>
                        <th class="text-center">L/P</th>
                        <th>Kelas/Jabatan</th>
                        <th>No. Telepon</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $anggota)
                    <tr data-kelas="{{ $anggota->kelas }}">
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-primary fw-bold">{{ $anggota->nis ?? '-' }}</td>
                        <td class="fw-bold">{{ $anggota->nama_anggota }}</td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border">
                                {{ $anggota->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-success border">
                                {{ $anggota->kelas }}
                            </span>
                        </td>
                        <td>{{ $anggota->no_telepon ?? '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="/anggota/edit/{{ $anggota->id_anggota}}" class="btn btn-sm btn-outline-primary rounded-0">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="/anggota/delete/{{ $anggota->id_anggota }}" 
                                   onclick="return confirm('Hapus anggota ini?')" 
                                   class="btn btn-sm btn-outline-danger rounded-0">
                                    <i class="bi bi-trash"></i>
                                </a>

                                <a href="/anggota/reset-password/{{ $anggota->id_anggota }}" 
                                onclick="return confirm('Reset password anggota ini?')" 
                                class="btn btn-sm btn-outline-warning rounded-0">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Data anggota masih kosong.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

{{-- LIVE SEARCH + FILTER KELAS/JABATAN --}}
<script>
(function () {
    const searchInput = document.getElementById("searchInput");
    const filterKelas  = document.getElementById("filterKelas");
    const rows         = document.querySelectorAll("#anggotaTable tbody tr");

    function applyFilters() {
        const keyword     = searchInput.value.toLowerCase();
        const kelasFilter = filterKelas.value;

        rows.forEach(row => {
            if (!row.dataset.kelas) return; // skip baris "data kosong"

            const matchSearch = row.innerText.toLowerCase().includes(keyword);
            const matchKelas  = kelasFilter === "" || row.dataset.kelas.trim().toUpperCase() === kelasFilter.toUpperCase();

            row.style.display = (matchSearch && matchKelas) ? "" : "none";
        });
    }

    searchInput.addEventListener("keyup", applyFilters);
    filterKelas.addEventListener("change", applyFilters);
})();
</script>

@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        confirmButtonColor: '#198754'
    });
</script>
@endif