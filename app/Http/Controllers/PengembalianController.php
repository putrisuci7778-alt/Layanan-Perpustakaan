<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Denda;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $data = Pengembalian::orderBy('created_at', 'desc')->get();
        return view('admin.pengembalian.index', compact('data'));
    }

    public function create()
    {
        $peminjaman = Peminjaman::where('status_pinjam', 'Dipinjam')->get();
        return view('admin.pengembalian.create', compact('peminjaman'));
    }

public function store(Request $request)
{
    // 1. Ambil data pinjaman berdasarkan nomor yang dipilih
     \Log::info('store dipanggil', ['no_pinjam' => $request->no_pinjam]);
    $pinjam = \App\Models\Peminjaman::where('no_pinjam', $request->no_pinjam)->first();
     \Log::info('data pinjam', ['id_peminjaman' => $pinjam->id_peminjaman ?? 'NULL']);
    


    if (!$pinjam) {
        return redirect()->back()->with('error', 'Nomor Pinjam tidak valid.');
    }

    // 2. Hitung Denda
    $tgl_kembali = strtotime($request->tanggal_kembali);
    $tgl_tenggat = strtotime($pinjam->tenggat);
    $hari_terlambat = floor(($tgl_kembali - $tgl_tenggat) / 86400);

    // Hitung denda telat
    $denda_akhir = ($hari_terlambat > 0) ? ($hari_terlambat * 10000) : 0;
    
    // Tambah denda kalau buku rusak/hilang (meskipun tepat waktu)
    if ($request->kondisi != 'Baik') { 
        $denda_akhir += 50000; 
    }

    // 3. SIMPAN KE TABEL PENGEMBALIAN
    \App\Models\Pengembalian::create([
        'id_peminjaman'   => $pinjam->id_peminjaman,
        'no_pinjam'       => $pinjam->no_pinjam,
        'nama_anggota'    => $pinjam->nama_anggota,
        'id_buku'         => $pinjam->id_buku,
        'judul_buku'      => $pinjam->judul_buku,
        'jumlah'          => $pinjam->jumlah,
        'tanggal_pinjam'  => $pinjam->tanggal_pinjam,
        'tenggat'         => $pinjam->tenggat,
        'tanggal_kembali' => $request->tanggal_kembali,
        'kondisi'         => $request->kondisi,
        'denda'           => $denda_akhir,
        'status'          => ($hari_terlambat > 0) ? "Terlambat $hari_terlambat Hari" : "Tepat Waktu",
        'status_laporan'  => 'Belum Diajukan'
    ]);

    // LOGIKA OTOMATIS: Berapapun dendanya, kalau lebih dari 0 langsung buat tagihan di tabel denda
    if ($denda_akhir > 0) {
        \App\Models\Denda::create([
            'id_peminjaman'   => $pinjam->id_peminjaman,
            'no_pinjam'       => $pinjam->no_pinjam,
            'nama_anggota'    => $pinjam->nama_anggota,
            'judul_buku'      => $pinjam->judul_buku,
            'tanggal_pinjam'  => $pinjam->tanggal_pinjam,
            'tenggat'         => $pinjam->tenggat,
            'tanggal_kembali' => $request->tanggal_kembali,
            'total_denda'     => $denda_akhir,
            'status'          => 'Belum Bayar'
        ]);
    }

    // 4. Update status peminjaman agar tidak bisa dikembalikan dua kali
   if ($hari_terlambat > 0) {

    $pinjam->update([
        'status_pinjam' => 'Sudah Kembali Terlambat'
    ]);

} else {

    $pinjam->update([
        'status_pinjam' => 'Sudah Kembali'
    ]);

}

    // 5. Tambah stok buku kembali (Hanya jika kondisinya Baik)
    if ($request->kondisi == 'Baik') {
        \App\Models\Buku::find($pinjam->id_buku)->increment('jumlah', $pinjam->jumlah);
    }

    return redirect('/pengembalian')->with('success', 'Pengembalian buku berhasil disimpan!');
}

public function edit($id)
{
    $pengembalian = Pengembalian::findOrFail($id);
    return view('admin.pengembalian.edit', compact('pengembalian'));
}

public function update(Request $request, $id)
{
    $pengembalian = Pengembalian::findOrFail($id);

    // update dasar
    $pengembalian->tanggal_kembali = $request->tanggal_kembali;
    $pengembalian->kondisi = $request->kondisi;

    $denda = 0;

    // ===== HITUNG TERLAMBAT =====
    $tanggalKembali = Carbon::parse($request->tanggal_kembali);
    $tenggat = Carbon::parse($pengembalian->tenggat);

    $terlambatHari = 0;

    if ($tanggalKembali->gt($tenggat)) {
        $terlambatHari = $tenggat->diffInDays($tanggalKembali);
        $denda += 10000 * $terlambatHari;
        $pengembalian->status = "Terlambat $terlambatHari Hari";
    } else {
        $pengembalian->status = "Tepat Waktu";
    }

    // ===== DENDA RUSAK / HILANG =====
    if ($request->kondisi == 'Rusak' || $request->kondisi == 'Hilang') {
        $denda += 50000;
    }

    $pengembalian->denda = $denda;
    $pengembalian->save();

    // ======================================================
    // 🔥 SYNC KE TABEL DENDA
    // ======================================================
    $dendaModel = \App\Models\Denda::where('no_pinjam', $pengembalian->no_pinjam)->first();


    if ($denda > 0) {
        if ($dendaModel) {
            $dendaModel->update([
                'total_denda'     => $denda,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status'          => ($dendaModel->status == 'Lunas') ? 'Lunas' : 'Belum Bayar',
            ]);
        } else {
            $pinjam = \App\Models\Peminjaman::where('no_pinjam', $pengembalian->no_pinjam)->first();

            \App\Models\Denda::create([
                'id_peminjaman'   => $pinjam->id_peminjaman,
                'no_pinjam'       => $pengembalian->no_pinjam,
                'nama_anggota'    => $pengembalian->nama_anggota,
                'judul_buku'      => $pengembalian->judul_buku,
                'tanggal_pinjam'  => $pengembalian->tanggal_pinjam,
                'tenggat'         => $pengembalian->tenggat,
                'tanggal_kembali' => $request->tanggal_kembali,
                'total_denda'     => $denda,
                'status'          => 'Belum Bayar'
            ]);
        }
    } else {
        if ($dendaModel) {
            $dendaModel->delete();
        }
    }

    // ======================================================
    // 🔥 STATUS LAPORAN (TAMBAHAN BARU DARI REVISI)
    // ======================================================
    if ($request->from_laporan) {

        $pengembalian->status_laporan = 'Belum Diajukan';
        $pengembalian->alasan_penolakan = null;
        $pengembalian->save();

        return redirect('/laporan/pengembalian')
            ->with('success', 'Data berhasil direvisi & diajukan kembali');
    }

    // DEFAULT (CRUD biasa)
    $pengembalian->status_laporan = 'Belum Diajukan';
    $pengembalian->alasan_penolakan = null;
    $pengembalian->save();

    return redirect('/pengembalian')
        ->with('success', 'Data pengembalian berhasil diperbarui!');
}

    public function destroy($id)
    {
        Pengembalian::findOrFail($id)->delete();
        return redirect('/pengembalian')->with('success', 'Data pengembalian berhasil dihapus!');
    }

    
}