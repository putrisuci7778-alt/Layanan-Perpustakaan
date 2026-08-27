<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AkunKepalaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ArsipLaporanController;




// Halaman depan (Login)
Route::get('/', function () {
    return redirect('/login');
});

// HALAMAN LOGIN (WAJIB ADA)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Jalur untuk Admin
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard');

// Jalur untuk Kepala (INI YANG KAMU CARI)
Route::get('/kepala/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:kepala'])
    ->name('kepala.dashboard');

    Route::get('/lupa_password', function () {
    return view('auth.lupa_password');
})->middleware('guest')->name('password.request');

// Route untuk proses kirim email (logic bawaan laravel)
// Route::post('/lupa_password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');


Route::middleware('auth')->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

});
// Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

Route::prefix('buku')->group(function () {
    Route::get('/', [BukuController::class, 'index']);
    Route::get('/create', [BukuController::class, 'create']);
    Route::post('/store', [BukuController::class, 'store']);
    Route::get('/edit/{id_buku}', [BukuController::class, 'edit']);
    Route::post('/update/{id_buku}', [BukuController::class, 'update']);
    Route::get('/delete/{id_buku}', [BukuController::class, 'destroy']);
});

Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/anggota/create', [AnggotaController::class, 'create']);
Route::post('/anggota/store', [AnggotaController::class, 'store']);
Route::get('/anggota/edit/{id_anggota}', [AnggotaController::class, 'edit']);
Route::post('/anggota/update/{id_anggota}', [AnggotaController::class, 'update']);
Route::get('/anggota/delete/{id_anggota}', [AnggotaController::class, 'destroy']);
Route::get('/anggota/reset-password/{id_anggota}', [AnggotaController::class, 'resetPassword'])
    ->name('anggota.resetPassword');

Route::middleware(['auth'])->group(function () {
Route::resource('akun-kepala', AkunKepalaController::class);
Route::put('/akun-kepala/{id_user}/reset-password', [AkunKepalaController::class, 'resetPassword'])
->name('akun-kepala.reset-password');
});

Route::get('/peminjaman', [PeminjamanController::class, 'index']);
Route::get('/peminjaman/cek-limit/{id}', [PeminjamanController::class, 'cekLimit']);
Route::get('/peminjaman/create', [PeminjamanController::class, 'create']);
Route::post('/peminjaman/store', [PeminjamanController::class, 'store']);
Route::get('/peminjaman/edit/{id_peminjaman}', [PeminjamanController::class, 'edit']);
Route::post('/peminjaman/update/{id_peminjaman}', [PeminjamanController::class, 'update']);
Route::get('/peminjaman/delete/{id_peminjaman}', [PeminjamanController::class, 'destroy']);
Route::put('/peminjaman/approve/{id_peminjaman}', [PeminjamanController::class, 'approve']);
Route::put('/peminjaman/tolak/{id_peminjaman}', [PeminjamanController::class, 'tolak']);

Route::get('/pengembalian', [PengembalianController::class, 'index']);
Route::get('/pengembalian/create', [PengembalianController::class, 'create']);
Route::post('/pengembalian/store', [PengembalianController::class, 'store']);
Route::get('/pengembalian/edit/{id_pengembalian}', [PengembalianController::class, 'edit']);
Route::put('/pengembalian/update/{id_pengembalian}', [PengembalianController::class, 'update']);
Route::get('/pengembalian/delete/{id_pengembalian}', [PengembalianController::class, 'destroy']);

Route::get('/denda', [DendaController::class, 'index']);
Route::get('/denda/proses/{id_denda}', [DendaController::class, 'proses']); // Route untuk proses bayar
Route::get('/denda/edit/{id_denda}', [DendaController::class, 'edit']);
Route::post('/denda/update/{id_denda}', [DendaController::class, 'update_bayar']);
Route::put('/denda/update/{id_denda}', [DendaController::class, 'update']);
Route::get('/denda/struk/{id}', [DendaController::class, 'struk']);

Route::get('/laporan/stok_buku', [LaporanController::class, 'stok_buku']);
Route::get('/laporan/anggota', [LaporanController::class, 'anggota']);
Route::get('/laporan/peminjaman', [LaporanController::class, 'peminjaman']);
Route::get('/laporan/pengembalian', [LaporanController::class, 'pengembalian']);
Route::get('/laporan/denda', [LaporanController::class, 'denda']);

// ================= PEMINJAMAN =================
Route::post('/laporan/peminjaman/ajukan', [LaporanController::class, 'ajukanLaporan'])
    ->name('laporan.peminjaman.ajukan');

Route::post('/laporan/peminjaman/setuju_semua', [LaporanController::class, 'setujuSemuaPeminjaman'])
    ->name('laporan.peminjaman.setuju_semua');

Route::post('/laporan/peminjaman/tolak_semua', [LaporanController::class, 'tolakSemuaPeminjaman'])
    ->name('laporan.peminjaman.tolak_semua');

Route::post('/laporan/peminjaman/setuju/{id_peminjaman}', [LaporanController::class, 'setujuPeminjamanItem']);
Route::post('/laporan/peminjaman/tolak/{id_peminjaman}', [LaporanController::class, 'tolakPeminjamanItem']);


// ================= PENGEMBALIAN =================
Route::post('/laporan/pengembalian/ajukan', [LaporanController::class, 'ajukanPengembalian'])
    ->name('laporan.pengembalian.ajukan');

Route::post('/laporan/pengembalian/setuju_semua', [LaporanController::class, 'setujuSemuaPengembalian'])
    ->name('laporan.pengembalian.setuju_semua');

Route::post('/laporan/pengembalian/tolak_semua', [LaporanController::class, 'tolakSemuaPengembalian'])
    ->name('laporan.pengembalian.tolak_semua');

Route::post('/laporan/pengembalian/setuju/{id_pengembalian}', [LaporanController::class, 'setujuPengembalianItem']);
Route::post('/laporan/pengembalian/tolak/{id_pengembalian}', [LaporanController::class, 'tolakPengembalianItem']);

// ================= DENDA =================
Route::post('/laporan/denda/ajukan', [LaporanController::class, 'ajukanDenda'])
    ->name('laporan.denda.ajukan');

Route::post('/laporan/denda/setuju_semua', [LaporanController::class, 'setujuSemuaDenda'])
    ->name('laporan.denda.setuju_semua');

Route::post('/laporan/denda/tolak_semua', [LaporanController::class, 'tolakSemuaDenda'])
    ->name('laporan.denda.tolak_semua');

Route::post('/laporan/denda/setuju/{id_denda}', [LaporanController::class, 'setujuDendaItem']);
Route::post('/laporan/denda/tolak/{id_denda}', [LaporanController::class, 'tolakDendaItem']);

Route::get('/laporan/{jenis}/pdf', [App\Http\Controllers\LaporanController::class, 'exportPdf']);

Route::get('/arsip-laporan', [ArsipLaporanController::class, 'index']);
Route::get('/arsip-laporan/{id}', [ArsipLaporanController::class, 'show']);
/* =========================
   GUEST (belum login)
========================= */
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

// --- ROUTE KHUSUS PEMINJAM (Sudah Login) ---
Route::middleware(['auth', 'role:peminjam'])->group(function () {

    Route::get('/katalog', [PeminjamController::class, 'katalog'])->name('peminjam.katalog');
    Route::get('/katalog/{id}', [PeminjamController::class, 'detail'])->name('peminjam.detail');
    Route::get('/pinjam/{id}', [PeminjamController::class, 'pinjam'])
    ->name('peminjam.pinjam');
    Route::post('/peminjam/pinjam/store', [PeminjamController::class, 'storePinjam'])
    ->name('peminjam.pinjam.store');
    Route::get('/riwayat', [PeminjamController::class, 'riwayat'])->name('peminjam.riwayat');


    Route::get('/cek-gd', function () {
    return [
        'gd_loaded' => extension_loaded('gd'),
        'gd_version' => phpversion('gd'),
    ];
});
});

// Route::get('/', function () {
//     return view('welcome');
// });
