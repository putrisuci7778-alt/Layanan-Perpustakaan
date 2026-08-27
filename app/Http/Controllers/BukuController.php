<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\ArsipLaporan;

class BukuController extends Controller
{
    public function index()
    {
        // Menampilkan buku terbaru di urutan paling atas
        $data = Buku::orderBy('created_at', 'desc')->get();
        return view('admin.buku.index', compact('data'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        // Validasi input sederhana agar tidak ada data kosong
        $request->validate([
            'judul' => 'required',
            'jumlah' => 'required|numeric|min:0',
        ]);

        Buku::create([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'isbn' => $request->isbn,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
        ]);

        return redirect('/buku')->with('success', 'Buku baru berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        // Validasi: Admin tidak boleh mengubah jumlah buku jadi lebih kecil 
        // dari jumlah buku yang sedang dipinjam saat ini.
        $sedang_dipinjam = Peminjaman::where('id_buku', $id)
        ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
        ->sum('jumlah');
        
        if ($request->jumlah < $sedang_dipinjam) {
            return redirect()->back()->with('error', 'Gagal! Stok tidak boleh kurang dari jumlah buku yang sedang dipinjam (Terpinjam: ' . $sedang_dipinjam . ')');
        }

        $buku->update([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'isbn' => $request->isbn,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        // PROTEKSI: Cek apakah buku ini masih ada di daftar pinjam
        $cek_pinjam = Peminjaman::where('id_buku', $id)
        ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
        ->exists();

        if ($cek_pinjam) {
            return redirect('/buku')->with('error', 'Buku tidak bisa dihapus karena masih ada siswa yang meminjam buku ini!');
        }

        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect('/buku')->with('success', 'Buku berhasil dihapus!');
    }
}