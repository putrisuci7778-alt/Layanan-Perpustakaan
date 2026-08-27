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

    {{-- HEADER --}}
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-success">
            <i class="bi bi-person-badge me-2"></i>DATA AKUN KEPALA PERPUSTAKAAN
        </h6>

        <div class="input-group input-group-sm search-box">
            <input type="text" id="searchInput" class="form-control" placeholder="Cari akun kepala...">
            <button class="btn btn-success" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    {{-- BUTTON TAMBAH --}}
    <div class="px-3 py-2">
        <a href="/akun-kepala/create" class="btn btn-success btn-sm rounded-0">
            <i class="bi bi-plus-lg me-1"></i> Tambah Akun
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card-body pt-0">
        <div class="table-responsive">

            <table class="table-custom" id="kepalaTable">

            <thead>
    <tr>
        <th width="50" class="text-center">No</th>
        <th>Nama</th>
        <th>Username</th>
        <th class="text-center" width="180">Aksi</th>
    </tr>
</thead>

<tbody>
    @forelse($kepala as $item)
    <tr>
        <td class="text-center">
            {{ $loop->iteration }}
        </td>

        <td class="fw-bold">
            {{ $item->name }}
        </td>

        <td class="text-primary fw-bold">
            {{ $item->username }}
        </td>

        <td class="text-center">
            <div class="btn-group">

                {{-- EDIT --}}
                <a href="/akun-kepala/{{ $item->id_user }}/edit"
                   class="btn btn-sm btn-outline-primary rounded-0">
                    <i class="bi bi-pencil"></i>
                </a>

                {{-- RESET PASSWORD --}}
                <form action="{{ route('akun-kepala.reset-password', $item->id_user) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('PUT')

                    <button type="submit"
                            onclick="return confirm('Reset password akun ini?')"
                            class="btn btn-sm btn-outline-warning rounded-0">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </form>

                {{-- HAPUS --}}
                <form action="/akun-kepala/{{ $item->id_user }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            onclick="return confirm('Hapus akun ini?')"
                            class="btn btn-sm btn-outline-danger rounded-0">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>

            </div>
        </td>
    </tr>

    @empty
    <tr>
        <td colspan="4" class="text-center py-5 text-muted">
            Data akun kepala perpustakaan masih kosong.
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
    let rows = document.querySelectorAll("#kepalaTable tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });

});
</script>
@endsection