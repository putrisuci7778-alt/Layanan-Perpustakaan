<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipLaporan; 
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Denda;
use App\Models\ArsipLaporanDetail;

class ArsipLaporanController extends Controller
{
    //
    public function index(Request $request)
{
    $query = ArsipLaporan::query();

    if ($request->filled('jenis')) {
        $query->where('jenis_laporan', $request->jenis);
    }

    if ($request->filled('bulan')) {
        $query->where('periode_bulan', $request->bulan);
    }

    if ($request->filled('tahun')) {
        $query->where('periode_tahun', $request->tahun);
    }

    $data = $query->latest()->get();

    return view('arsip_laporan.index', compact('data'));
}

public function show($id)
{
    $arsip = ArsipLaporan::findOrFail($id);

    // ✅ Ambil dari arsip_laporan_details, bukan tabel asli
    $data = $arsip->detail()->get();

    return view('arsip_laporan.show', compact('arsip', 'data'));
}

// public function show($id)
// {
//     $arsip = ArsipLaporan::findOrFail($id);

//     $data = collect();

//     if ($arsip->jenis_laporan == 'peminjaman') {
//         // Hapus with() jika model Peminjaman juga tidak punya relasi
//         $data = Peminjaman::whereMonth('tanggal_pinjam', $arsip->periode_bulan)
//             ->whereYear('tanggal_pinjam', $arsip->periode_tahun)
//             ->get();
//     }

//     if ($arsip->jenis_laporan == 'pengembalian') {
//         // ✅ Langsung query tanpa with() karena semua kolom ada di tabel pengembalian
//         $data = Pengembalian::whereMonth('tanggal_kembali', $arsip->periode_bulan)
//             ->whereYear('tanggal_kembali', $arsip->periode_tahun)
//             ->get();
//     }

//     if ($arsip->jenis_laporan == 'denda') {
//         // Hapus with() jika model Denda juga tidak punya relasi
//         $data = Denda::whereMonth('tanggal_bayar', $arsip->periode_bulan)
//             ->whereYear('tanggal_bayar', $arsip->periode_tahun)
//             ->get();
//     }

//     return view('arsip_laporan.show', compact('arsip', 'data'));
// }


public function detail()
{
    return $this->hasMany(ArsipLaporanDetail::class, 'arsip_laporan_id');
}
}
