<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Denda;
use App\Models\Buku;
use App\Models\Anggota;

class PeminjamController extends Controller
{
    // KATALOG
    public function katalog(Request $request)
    {
        $query = Buku::query();

        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('pengarang', 'like', '%' . $request->search . '%');
        }

        $bukus = $query->latest()->get();

        return view('peminjam.katalog', compact('bukus'));
    }

    public function storePinjam(Request $request)
{
    //  dd('MASUK STORE');
    $user = Auth::user();

    // cek relasi anggota
    if (!$user->anggota) {
        return back()->with('error', 'Data anggota tidak ditemukan');
    }

    $anggota = $user->anggota;
    // dd($anggota->id);

    $buku = Buku::findOrFail($request->id_buku);

    // cek stok
    if ($buku->jumlah < $request->jumlah) {
        return back()->with('error', 'Stok buku tidak mencukupi');
    }

    // =========================
    // BATAS MAKSIMAL 3 BUKU
    // =========================

// Aturan 1: Maks 3 transaksi aktif
// $totalPeminjaman = Peminjaman::where('id_anggota', $anggota->id)
//     ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
//     ->count();
// if ($totalPeminjaman >= 3) {

$totalPeminjaman = Peminjaman::where('id_anggota', $anggota->id)
    ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
    ->sum('jumlah');

if (($totalPeminjaman + $request->jumlah) > 3) {
    return back()->with('error', 'Anda telah mencapai batas maksimal 3 peminjaman aktif.');
}

// Aturan 2: Maks jumlah buku per transaksi
if ($request->jenis_peminjaman == 'Pribadi' && $request->jumlah > 3) {
    return back()->with('error', 'Peminjaman pribadi maksimal 3 buku!');
}

if ($request->jenis_peminjaman == 'Kelas' && $request->jumlah > 35) {
    return back()->with('error', 'Peminjaman kelas maksimal 35 buku!');
}

    // $totalPinjamAktif = Peminjaman::where('id_anggota', $anggota->id)
    //     ->where('status_pinjam', 'Dipinjam')
    //     ->sum('jumlah');

    // $totalMenunggu = Peminjaman::where('id_anggota', $anggota->id)
    //     ->where('status_pengajuan', 'Menunggu')
    //     ->sum('jumlah');

    // $totalSemua = $totalPinjamAktif + $totalMenunggu + $request->jumlah;

    // if ($totalSemua > 2) {
    //     return back()->with('error', 'Maksimal peminjaman pribadi adalah 2 buku');
    // }

    // nomor peminjaman

    // simpan pengajuan

        $count = Peminjaman::count();

    $no_pinjam = 'PJ-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
   Peminjaman::create([
        

        'no_pinjam' => $no_pinjam,

        'id_anggota' => $anggota->id_anggota,
        'nama_anggota' => $anggota->nama_anggota,

        'id_buku' => $buku->id_buku,
        'judul_buku' => $buku->judul,

        'jenis_peminjaman' => 'Pribadi',

        'status_pengajuan' => 'Menunggu',

        'jumlah' => $request->jumlah,

        'tanggal_pinjam' => $request->tanggal_pinjam,

        'tenggat' => date(
            'Y-m-d',
            strtotime($request->tanggal_pinjam . ' +3 days')
        ),

        'status_pinjam' => 'Menunggu',

    ]);
    // dd($pinjam);

    return redirect('/riwayat')
        ->with('success', 'Peminjaman buku berhasil diajukan dan menunggu persetujuan');
}

    // RIWAYAT
   public function riwayat()
{
    $user = Auth::user();

    // 🔥 CEK RELASI
    if (!$user->anggota) {
        return back()->with('error', 'Data anggota tidak ditemukan');
    }

    $id_anggota = $user->anggota->id_anggota;

    $riwayats = Peminjaman::with(['pengembalian','denda'])
        ->where('id_anggota', $id_anggota)
        ->latest()
        ->get();

    return view('peminjam.riwayat', compact('riwayats'));
}
    // DETAIL BUKU
public function detail($id)
{
    $buku = Buku::findOrFail($id);

    $user = Auth::user();
    $totalPeminjaman = 0;

    if ($user->anggota) {

    $totalPeminjaman = Peminjaman::where('id_anggota', $user->anggota->id_anggota)
    ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
    ->sum('jumlah');
    }

    return view('peminjam.detail', compact('buku', 'totalPeminjaman'));
}

public function pinjam($id)
{
    $buku = Buku::findOrFail($id);
    $user = Auth::user();

    if (!$user->anggota) {
        return redirect()->route('peminjam.katalog')
            ->with('error', 'Data anggota tidak ditemukan.');
    }

    $totalPeminjaman = Peminjaman::where('id_anggota', $user->anggota->id_anggota)
        ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
        ->sum('jumlah');
        // ->count();

    if ($totalPeminjaman >= 3) {
        return redirect()->route('peminjam.katalog')
            ->with('error', 'Anda telah mencapai batas maksimal 3 peminjaman aktif.');
    }

    return view('peminjam.pinjam', compact('buku'));
}

    // public function detail($id)
    // {
    //     $buku = Buku::findOrFail($id);
    //     return view('peminjam.detail', compact('buku'));
    // }

//     public function pinjam($id)
// {
//     $buku = Buku::findOrFail($id);

//     return view('peminjam.pinjam', compact('buku'));
// }
}