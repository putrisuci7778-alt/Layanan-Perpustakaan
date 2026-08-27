<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Pengembalian;
use App\Models\Denda;



class PeminjamanController extends Controller
{
    public function index() {
        $data = Peminjaman::orderBy('created_at', 'desc')->get();
        return view('admin.peminjaman.index', compact('data'));
    }

    public function create() {
        $anggota = Anggota::all();
        $buku = Buku::where('jumlah', '>', 0)->get();

        return view('admin.peminjaman.create', compact('anggota', 'buku'));
    }

    public function store(Request $request) {
        $buku = Buku::find($request->id_buku);
        $anggota = Anggota::findOrFail($request->id_anggota);

        $totalPeminjaman = Peminjaman::where('id_anggota', $anggota->id_anggota)
    ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
    ->sum('jumlah');

if (($totalPeminjaman + $request->jumlah) > 3
    && $request->jenis_peminjaman == 'Pribadi') {

    return back()->with(
        'error',
        'Anggota telah mencapai batas maksimal 3 buku yang belum dikembalikan.'
    );
}

        if (
            $request->jenis_peminjaman == 'Pribadi'
            && $request->jumlah > 3) {
                return back()->with('error','Peminjaman pribadi maksimal 3 buku!');}

                if (
                    $request->jenis_peminjaman == 'Kelas'
                    && $request->jumlah > 35) {
                        return back()->with('error','Peminjaman kelas maksimal 35 buku!');
                        }

        if ($buku->jumlah < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak cukup!');
        }

        $last = Peminjaman::orderByRaw('CAST(SUBSTRING(no_pinjam, 4) AS UNSIGNED) DESC')->first();
        $lastNumber = $last ? intval(substr($last->no_pinjam, 3)) : 0;
        $no_pinjam = 'PJ-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        // $count = Peminjaman::count();
        // $no_pinjam = 'PJ-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        
        Peminjaman::create([
            'no_pinjam' => $no_pinjam,
            'id_anggota' => $anggota->id_anggota,
            'nama_anggota' => $anggota->nama_anggota,
            'id_buku' => $buku->id_buku,
            'judul_buku' => $buku->judul, 
            'jenis_peminjaman' => $request->jenis_peminjaman,
            'status_pengajuan' => 'Disetujui',
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tenggat' => date('Y-m-d', strtotime($request->tanggal_pinjam . ' +3 days')),
            'status_pinjam' => 'Dipinjam', // Default status saat baru meminjam
        ]);


        $buku->decrement('jumlah', $request->jumlah);

        return redirect('/peminjaman')->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    // --- FUNGSI EDIT ---
    public function edit($id) {
        $peminjaman = Peminjaman::findOrFail($id);
        $anggota = Anggota::all();
        $buku = Buku::all();
        return view('admin.peminjaman.edit', compact('peminjaman', 'anggota', 'buku'));
    }

    // --- FUNGSI UPDATE ---
public function update(Request $request, $id)
{
    $peminjaman = Peminjaman::findOrFail($id);
    $anggota = Anggota::findOrFail($request->id_anggota);
    $bukuBaru = Buku::findOrFail($request->id_buku);
    $bukuLama = Buku::findOrFail($peminjaman->id_buku); // ← buku sebelum diedit

    // ✅ Validasi jumlah
    if ($request->jenis_peminjaman == 'Pribadi' && $request->jumlah > 3) {
        return back()->with('error', 'Peminjaman pribadi maksimal 3 buku!');
    }
    if ($request->jenis_peminjaman == 'Kelas' && $request->jumlah > 35) {
        return back()->with('error', 'Peminjaman kelas maksimal 35 buku!');
    }

    // ✅ Kembalikan stok buku LAMA dulu (pulihkan jumlah yang dulu dipinjam)
    $bukuLama->increment('jumlah', $peminjaman->jumlah);

    // ✅ Cek stok buku BARU cukup atau tidak
    $bukuBaru->refresh(); // pastikan data jumlah sudah terupdate
    if ($bukuBaru->jumlah < $request->jumlah) {
        // Rollback: kembalikan stok lama seperti semula
        $bukuLama->decrement('jumlah', $peminjaman->jumlah);
        return back()->with('error', 'Stok buku tidak mencukupi! (Tersedia: ' . $bukuBaru->jumlah . ')');
    }

    // ✅ Kurangi stok buku BARU sesuai jumlah baru
    $bukuBaru->decrement('jumlah', $request->jumlah);

    // ✅ Update data peminjaman
    $peminjaman->update([
        'id_anggota'       => $request->id_anggota,
        'nama_anggota'     => $anggota->nama_anggota,
        'id_buku'          => $request->id_buku,
        'judul_buku'       => $bukuBaru->judul,
        'jenis_peminjaman' => $request->jenis_peminjaman,
        'tanggal_pinjam'   => $request->tanggal_pinjam,
        'jumlah'           => $request->jumlah,
        'tenggat'          => date('Y-m-d', strtotime($request->tanggal_pinjam . ' +3 days')),
    ]);

    if ($request->from_laporan) {
        $peminjaman->update([
            'status_laporan'   => 'Belum Diajukan',
            'alasan_penolakan' => null
        ]);
        return redirect('/laporan/peminjaman')
            ->with('success', 'Data berhasil direvisi. Silakan ajukan kembali.');
    }

    $peminjaman->update([
        'status_laporan'   => 'Belum Diajukan',
        'alasan_penolakan' => null
    ]);

    return redirect('/peminjaman')->with('success', 'Data peminjaman berhasil diperbarui!');

    if ($request->jenis_peminjaman == 'Pribadi') {
    $totalAktif = Peminjaman::where('id_anggota', $request->id_anggota)
        ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
        ->where('id_peminjaman', '!=', $id) // exclude data ini sendiri
        ->sum('jumlah');

    if (($totalAktif + $request->jumlah) > 3) {
        return back()->with('error', 'Anggota telah mencapai batas maksimal 3 buku aktif.');
    }
}
}

public function cekLimit($id)
{
    $totalAktif = Peminjaman::where('id_anggota', $id)
        ->whereIn('status_pinjam', ['Dipinjam', 'Menunggu'])
        ->sum('jumlah');

    return response()->json([
        'jumlah_aktif'   => $totalAktif,
        'limit_tercapai' => $totalAktif >= 3
    ]);
}

public function destroy($id) {
    $pinjam = Peminjaman::findOrFail($id);

    // Cek apakah peminjaman ini masih punya catatan denda
    $adaDenda = Denda::where('id_peminjaman', $id)->exists();

    if ($adaDenda) {
        return redirect('/peminjaman')->with(
            'error',
            'Data peminjaman tidak bisa dihapus karena masih memiliki catatan denda terkait!'
        );
    }

    // Kembalikan stok buku jika transaksi dihapus paksa
    $buku = Buku::find($pinjam->id_buku);
    if ($buku && $pinjam->status_pinjam == 'Dipinjam') {
        $buku->increment('jumlah', $pinjam->jumlah);
    }
    
    $pinjam->delete();
    return redirect('/peminjaman')->with('success', 'Data peminjaman berhasil dihapus!');
}

    // public function destroy($id) {
    //     $pinjam = Peminjaman::findOrFail($id);
        
    //     // Kembalikan stok buku jika transaksi dihapus paksa
    //     $buku = Buku::find($pinjam->id_buku);
    //     if ($buku && $pinjam->status_pinjam == 'Dipinjam') {
    //         $buku->increment('jumlah', $pinjam->jumlah);
    //     }
        
    //     $pinjam->delete();
    //     return redirect('/peminjaman')->with('success', 'Data peminjaman berhasil dihapus!');
    // }

    public function approve($id)
{
    $pinjam = Peminjaman::findOrFail($id);

    // cek stok
    $buku = Buku::findOrFail($pinjam->id_buku);

    if ($buku->jumlah < $pinjam->jumlah) {

        return back()->with(
            'error',
            'Stok buku tidak mencukupi'
        );
    }

    // kurangi stok
    $buku->decrement('jumlah', $pinjam->jumlah);

    // update status
    $pinjam->update([

        'status_pengajuan' => 'Disetujui',
        'status_pinjam' => 'Dipinjam',

    ]);

    return back()->with(
        'success',
        'Pengajuan berhasil disetujui'
    );
}

public function tolak($id)
{
    $pinjam = Peminjaman::findOrFail($id);

    $pinjam->update([

        'status_pengajuan' => 'Ditolak',
        'status_pinjam' => 'Ditolak',

    ]);

    return back()->with(
        'success',
        'Pengajuan berhasil ditolak'
    );
}
}
