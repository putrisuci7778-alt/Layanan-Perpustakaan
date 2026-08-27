@extends('layouts.admin')

@section('content')

<div class="card border-0 shadow-sm col-md-6 mx-auto">

    {{-- HEADER --}}
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="m-0 fw-bold text-success">
            EDIT AKUN KEPALA PERPUSTAKAAN
        </h6>
    </div>

    {{-- BODY --}}
    <div class="card-body p-4">

        <form action="/akun-kepala/{{ $kepala->id_user }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                {{-- NAMA --}}
                <div class="col-12">
                    <label class="form-label fw-bold">
                        Nama Lengkap
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ $kepala->name }}"
                           class="form-control"
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>

                {{-- USERNAME --}}
                <div class="col-12">
                    <label class="form-label fw-bold">
                        Username
                    </label>

                    <input type="text"
                           name="username"
                           value="{{ $kepala->username }}"
                           class="form-control"
                           placeholder="Masukkan username"
                           required>
                </div>

            </div>
            

            {{-- BUTTON --}}
            <div class="mt-4 border-top pt-3 text-end">
                <a href="/akun-kepala"
                class="btn btn-light rounded-0 px-4">
                Batal
            </a>
            
            <button type="submit"
            class="btn btn-success rounded-0 px-4 text-white">
            Update
        </button>
    </div>

        </form>

    </div>
</div>

@endsection