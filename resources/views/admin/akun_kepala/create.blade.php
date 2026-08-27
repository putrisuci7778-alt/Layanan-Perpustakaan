@extends('layouts.admin')

@section('content')

<div class="card border-0 shadow-sm col-md-6 mx-auto">

    {{-- HEADER --}}
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-success">
            TAMBAH AKUN KEPALA PERPUSTAKAAN
        </h6>
    </div>

    {{-- BODY --}}
    <div class="card-body p-4">
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <form action="/akun-kepala" method="POST">
            @csrf

            <div class="row g-3">

                {{-- NAMA --}}
                <div class="col-12">
                    <label class="form-label fw-bold">
                        Nama Lengkap
                    </label>

                    <input type="text"
                           name="name"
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
                           class="form-control"
                           placeholder="Masukkan username"
                           required>
                </div>

                {{-- PASSWORD --}}
                <div class="col-12">
    <label class="form-label fw-bold">
        Password
    </label>

    <div class="input-group">
        <input type="password"
               name="password"
               id="password"
               class="form-control"
               placeholder="Masukkan password"
               required
               style="border-right: none;">

        <span class="input-group-text"
              id="togglePassword"
              style="cursor:pointer; background:white; border-left:none; color:#198754;">
              
            <i class="bi bi-eye" id="eyeIcon"></i>

        </span>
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
            Simpan Akun
        </button>
    </div>

        </form>

    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordField = document.querySelector('#password');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function () {

        const type = passwordField.getAttribute('type') === 'password'
            ? 'text'
            : 'password';

        passwordField.setAttribute('type', type);

        eyeIcon.classList.toggle('bi-eye');
        eyeIcon.classList.toggle('bi-eye-slash');
    });
</script>
@endsection