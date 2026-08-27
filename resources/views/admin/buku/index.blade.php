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
</style>

<div class="card border-0 shadow-sm">

    {{-- HEADER ATAS (JUDUL + SEARCH POJOK KANAN) --}}
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-success">
            <i class="bi bi-book me-2"></i>DAFTAR BUKU
        </h6>

        <div class="input-group input-group-sm search-box">
            <input type="text" id="searchInput" class="form-control" placeholder="Cari buku...">
            <button class="btn btn-success" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    {{-- TOMBOL TAMBAH (Garis border-bottom dihapus agar konsisten) --}}
    <div class="px-3 py-2 ">
        <a href="/buku/create" class="btn btn-success btn-sm rounded-0">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card-body pt-0">
        <div class="table-responsive">
            <table class="table-custom" id="bukuTable">

                <thead>
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>ISBN</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $buku)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $buku->judul }}</td>
                        <td>{{ $buku->pengarang }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td class="text-primary fw-bold">{{ $buku->isbn }}</td>
                        <td>
                            <span class="badge bg-light text-success border">
                                {{ $buku->kategori }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $buku->jumlah <= 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ $buku->jumlah }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="/buku/edit/{{ $buku->id_buku }}" class="btn btn-sm btn-outline-primary rounded-0">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="/buku/delete/{{ $buku->id_buku }}" 
                                   onclick="return confirm('Hapus buku ini?')" 
                                   class="btn btn-sm btn-outline-danger rounded-0">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            Data buku masih kosong.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

{{-- LIVE SEARCH --}}
<script>
document.getElementById("searchInput").addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#bukuTable tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

@endsection