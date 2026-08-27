<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Denda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL DATA
        $totalBuku = Buku::count();

        $totalAnggota = Anggota::count();

        $totalPinjam = Peminjaman::where('status_pinjam', 'Dipinjam')->count();

        $totalKembali = Pengembalian::count();

        $totalDenda = Denda::where('status', 'Belum Bayar')->count();

        // TOTAL SEMUA PEMINJAMAN
        $totalSemuaPinjam = Peminjaman::count();

        // STOK MENIPIS
        $stokMenipis = Buku::where('jumlah', '<=', 3)->count();

        // BUKU RUSAK / HILANG
        $bukuRusakHilang = Pengembalian::whereIn('kondisi', [
            'Rusak',
            'Hilang'
        ])->count();

        // USER LOGIN
        $user = Auth::user();

        // DASHBOARD KEPALA
        if ($user->role == 'kepala') {

            return view('kepala.dashboard', compact(
                'totalBuku',
                'totalAnggota',
                'totalPinjam',
                'totalKembali',
                'totalDenda',
                'totalSemuaPinjam',
                'stokMenipis',
                'bukuRusakHilang'
            ));
        }

        // DASHBOARD ADMIN
        return view('admin.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'totalPinjam',
            'totalKembali',
            'totalDenda',
            'totalSemuaPinjam',
            'stokMenipis',
            'bukuRusakHilang'
        ));
    }
}