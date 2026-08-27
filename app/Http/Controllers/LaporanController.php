<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Denda;
use App\Models\ArsipLaporan;
use Barryvdh\DomPDF\Facade\Pdf;


class LaporanController extends Controller
{
    /* ===================== STOK BUKU ===================== */

    public function stok_buku()
{
    $data = Buku::withSum([
        'peminjaman as sedang_dipinjam' => function ($q) {
            $q->where('status_pinjam', 'Dipinjam');
        }
    ], 'jumlah')->get();

    $data->transform(function ($b) {
        // pastikan null jadi 0 kalau tidak ada peminjaman aktif
        $b->sedang_dipinjam = $b->sedang_dipinjam ?? 0;

        // jumlah di tabel buku SUDAH mencerminkan stok tersedia saat ini
        // (karena sudah dikurangi otomatis saat peminjaman terjadi)
        $b->tersedia = $b->jumlah;

        return $b;
    });

    $judul = "Laporan Data Buku";

    return view('laporan.stok_buku', compact('data', 'judul'))
        ->with('tipe', 'realtime')
        ->with('boleh_cetak', true);
}

// public function stok_buku()
// {
//     $data = Buku::withCount([
//         'peminjaman as sedang_dipinjam' => function ($q) {
//             $q->where('status_pinjam', 'Dipinjam');
//         }
//     ])->get();

//     // Hitung tersedia = jumlah stok - sedang dipinjam
//     $data->transform(function ($b) {
//         $b->tersedia = $b->jumlah - $b->sedang_dipinjam;
//         return $b;
//     });

//     $judul = "Laporan Data Buku";


//     return view('laporan.stok_buku', compact('data', 'judul'))
//     ->with('tipe', 'realtime')
//     ->with('boleh_cetak', true);

// }

    // public function stok_buku(Request $request)
    // {
    //     $query = Buku::query();

    //     if ($request->filled('search')) {
    //         $query->where('judul', 'like', '%' . $request->search . '%')
    //               ->orWhere('isbn', 'like', '%' . $request->search . '%');
    //     }

    //     if ($request->filled('kategori')) {
    //         $query->where('kategori', $request->kategori);
    //     }

    //     $data = $query->orderBy('judul', 'asc')->get();
    //     $list_kategori = Buku::select('kategori')->distinct()->get();
    //     $judul = "Laporan Stok Buku";

    //     return view('laporan.stok_buku', compact('data', 'judul', 'list_kategori'))
    //         ->with('tipe', 'realtime')
    //         ->with('boleh_cetak', true);
    // }

    /* ===================== ANGGOTA ===================== */
    public function anggota(Request $request)
    {
        $query = Anggota::query();

        if ($request->filled('search')) {
            $query->where('nama_anggota', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        $data = $query->orderBy('nama_anggota', 'asc')->get();
        $list_kelas = Anggota::select('kelas')->distinct()->get();
        $judul = "Laporan Data Anggota";

        return view('laporan.anggota', compact('data', 'judul', 'list_kelas'))
            ->with('tipe', 'realtime')
            ->with('boleh_cetak', true);
    }

    /* ===================== PEMINJAMAN ===================== */
    public function peminjaman(Request $request)
    {
        $query = Peminjaman::query();

        $adaBelum = Peminjaman::where('status_laporan', 'Belum Diajukan')->exists();
        $adaDiajukan = Peminjaman::where('status_laporan', 'Sedang Diajukan')->exists();
        $adaDitolak = Peminjaman::where('status_laporan', 'Ditolak')->exists();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('no_pinjam', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_anggota', 'like', '%' . $request->search . '%')
                  ->orWhere('judul_buku', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_pinjam', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_pinjam', $request->tahun);
        }

        $data = $query->latest()->get();
        $judul = "Laporan Peminjaman";

        // 🔥 FIX CETAK
        $boleh_cetak = $data->count() > 0 &&
                       $data->where('status_laporan', '!=', 'Disetujui')->count() == 0;

        return view('laporan.peminjaman', compact('data','judul','adaBelum','adaDiajukan','adaDitolak'))
            ->with('tipe', 'approval')
            ->with('boleh_cetak', $boleh_cetak);
    }

public function ajukanLaporan(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $query = Peminjaman::whereIn('status_laporan', ['Belum Diajukan', 'Ditolak']);

    if ($bulan) {
        $query->whereMonth('tanggal_pinjam', $bulan);
    }

    if ($tahun) {
        $query->whereYear('tanggal_pinjam', $tahun);
    }

    $query->update([
        'status_laporan' => 'Sedang Diajukan'
    ]);

    return back()->with('success', 'Laporan peminjaman berhasil diajukan.');
}

//     public function ajukanLaporan()
// {

//     Peminjaman::whereIn('status_laporan', ['Belum Diajukan', 'Ditolak'])
//         ->update([
//             'status_laporan' => 'Sedang Diajukan'
//         ]);

//     return back()->with('success', 'Laporan peminjaman berhasil diajukan.');
// }

    public function setujuPeminjamanItem($id)
{
    Peminjaman::where('id_peminjaman', $id)->update([
        'status_laporan' => 'Disetujui'
    ]);

    return back()->with('success', 'Data peminjaman disetujui.');
}

public function tolakPeminjamanItem(Request $request, $id)
{
    $request->validate([
        'alasan' => 'required'
    ]);

    Peminjaman::where('id_peminjaman', $id)->update([
        'status_laporan' => 'Ditolak',
        'alasan_penolakan' => $request->alasan
    ]);

    return back()->with('success', 'Data peminjaman ditolak.');
}

public function setujuSemuaPeminjaman(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    // 1. ambil data yang akan diarsipkan
    $data = Peminjaman::where('status_laporan', 'Sedang Diajukan')
        ->when($bulan, fn($q) => $q->whereMonth('tanggal_pinjam', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal_pinjam', $tahun))
        ->get();

    if ($data->isEmpty()) {
        return back()->with('error', 'Tidak ada data untuk diarsipkan.');
    }

    // 2. buat arsip header
    $arsip = ArsipLaporan::create([
        'jenis_laporan' => 'peminjaman',
        'periode_bulan' => $bulan,
        'periode_tahun' => $tahun,
        'tanggal_disetujui' => now(),
    ]);

    // 3. simpan SNAPSHOT detail (ini inti arsip)
    foreach ($data as $item) {
        $arsip->detail()->create([
            'no_pinjam' => $item->no_pinjam,
            'nama_anggota' => $item->nama_anggota,
            'judul_buku' => $item->judul_buku,
            'jumlah' => $item->jumlah,
            'tanggal_pinjam' => $item->tanggal_pinjam,
            'tenggat' => $item->tenggat,
            'status_pinjam' => $item->status_pinjam,
        ]);
    }

    // 4. update status di tabel utama
    Peminjaman::whereIn('id_peminjaman', $data->pluck('id_peminjaman'))
        ->update([
            'status_laporan' => 'Disetujui'
        ]);

    return back()->with('success', 'Laporan berhasil diarsipkan.');
}

    // public function setujuSemuaPeminjaman()
    // {
    //     Peminjaman::where('status_laporan', 'Sedang Diajukan')
    //         ->update(['status_laporan' => 'Disetujui']);

    //     return back();
    // }

public function tolakSemuaPeminjaman(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $query = Peminjaman::where('status_laporan', 'Sedang Diajukan');

    if ($bulan) {
        $query->whereMonth('tanggal_pinjam', $bulan);
    }

    if ($tahun) {
        $query->whereYear('tanggal_pinjam', $tahun);
    }

    $query->update([
        'status_laporan' => 'Ditolak',
        'alasan_penolakan' => 'Data tidak valid'
    ]);

    return back()->with('success', 'Semua data peminjaman ditolak.');
}

    // public function tolakSemuaPeminjaman()
    // {
    //     Peminjaman::where('status_laporan', 'Sedang Diajukan')
    //         ->update([
    //             'status_laporan' => 'Ditolak',
    //             'alasan_penolakan' => 'Data tidak valid'
    //         ]);

    //     return back();
    // }

    /* ===================== PENGEMBALIAN ===================== */
    public function pengembalian(Request $request)
    {
        $query = Pengembalian::query();

        $adaBelum = Pengembalian::where('status_laporan', 'Belum Diajukan')->exists();
        $adaDiajukan = Pengembalian::where('status_laporan', 'Sedang Diajukan')->exists();
        $adaDitolak = Pengembalian::where('status_laporan', 'Ditolak')->exists();

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_kembali', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_kembali', $request->tahun);
        }

        $data = $query->latest()->get();
        $judul = "Laporan Pengembalian";

        $boleh_cetak = $data->count() > 0 &&
                       $data->where('status_laporan', '!=', 'Disetujui')->count() == 0;

        return view('laporan.pengembalian', compact('data','judul','adaBelum','adaDiajukan','adaDitolak'))
            ->with('tipe', 'approval')
            ->with('boleh_cetak', $boleh_cetak);
    }

public function ajukanPengembalian(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $query = Pengembalian::whereIn('status_laporan', ['Belum Diajukan', 'Ditolak']);

    if ($bulan) {
        $query->whereMonth('tanggal_kembali', $bulan);
    }

    if ($tahun) {
        $query->whereYear('tanggal_kembali', $tahun);
    }

    $query->update([
        'status_laporan' => 'Sedang Diajukan'
    ]);

    return back()->with('success', 'Laporan pengembalian berhasil diajukan.');
}

// public function ajukanPengembalian()
// {
//     Pengembalian::whereIn('status_laporan', ['Belum Diajukan', 'Ditolak'])
//         ->update([
//             'status_laporan' => 'Sedang Diajukan'
//         ]);

//     return back()->with('success', 'Laporan pengembalian berhasil diajukan.');
// }

    public function setujuPengembalianItem($id)
{
    Pengembalian::where('id_pengembalian', $id)->update([
        'status_laporan' => 'Disetujui'
    ]);

    return back()->with('success', 'Data pengembalian disetujui.');
}

public function tolakPengembalianItem(Request $request, $id)
{
    $request->validate([
        'alasan' => 'required'
    ]);

    Pengembalian::where('id_pengembalian', $id)->update([
        'status_laporan' => 'Ditolak',
        'alasan_penolakan' => $request->alasan
    ]);

    return back()->with('success', 'Data pengembalian ditolak.');
}

public function setujuSemuaPengembalian(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $data = Pengembalian::where('status_laporan', 'Sedang Diajukan')
        ->when($bulan, fn($q) => $q->whereMonth('tanggal_kembali', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal_kembali', $tahun))
        ->get();

    if ($data->isEmpty()) {
        return back()->with('error', 'Tidak ada data untuk diarsipkan.');
    }

    $arsip = ArsipLaporan::create([
        'jenis_laporan' => 'pengembalian',
        'periode_bulan' => $bulan,
        'periode_tahun' => $tahun,
        'tanggal_disetujui' => now(),
    ]);

    foreach ($data as $item) {
        $arsip->detail()->create([
            'no_pinjam' => $item->no_pinjam,
            'nama_anggota' => $item->nama_anggota,
            'judul_buku' => $item->judul_buku,
            'tanggal_kembali' => $item->tanggal_kembali,
            'kondisi' => $item->kondisi,
        ]);
    }

    Pengembalian::whereIn('id_pengembalian', $data->pluck('id_pengembalian'))
        ->update([
            'status_laporan' => 'Disetujui'
        ]);

    return back()->with('success', 'Arsip pengembalian berhasil dibuat.');
}

    // public function setujuSemuaPengembalian()
    // {
    //     Pengembalian::where('status_laporan', 'Sedang Diajukan')
    //         ->update(['status_laporan' => 'Disetujui']);

    //     return back();
    // }


public function tolakSemuaPengembalian(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $query = Pengembalian::where('status_laporan', 'Sedang Diajukan');

    if ($bulan) {
        $query->whereMonth('tanggal_kembali', $bulan);
    }

    if ($tahun) {
        $query->whereYear('tanggal_kembali', $tahun);
    }

    $query->update([
        'status_laporan' => 'Ditolak',
        'alasan_penolakan' => 'Data tidak valid'
    ]);

    return back()->with('success', 'Semua data pengembalian ditolak.');
}

    // public function tolakSemuaPengembalian()
    // {
    //     Pengembalian::where('status_laporan', 'Sedang Diajukan')
    //         ->update([
    //             'status_laporan' => 'Ditolak',
    //             'alasan_penolakan' => 'Data tidak valid'
    //         ]);

    //     return back();
    // }

    /* ===================== DENDA ===================== */
    public function denda(Request $request)
    {
        $query = Denda::query();

        $adaBelum = Denda::where('status_laporan', 'Belum Diajukan')->exists();
        $adaDiajukan = Denda::where('status_laporan', 'Sedang Diajukan')->exists();
        $adaDitolak = Denda::where('status_laporan', 'Ditolak')->exists();

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_bayar', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_bayar', $request->tahun);
        }

        $data = $query->latest()->get();
        $total_uang_denda = $data->where('status', 'Lunas')->sum('total_denda');
        $judul = "Laporan Denda";

        $boleh_cetak = $data->count() > 0 &&
                       $data->where('status_laporan', '!=', 'Disetujui')->count() == 0;

        return view('laporan.denda', compact('data','judul','total_uang_denda','adaBelum','adaDiajukan','adaDitolak'))
            ->with('tipe', 'approval')
            ->with('boleh_cetak', $boleh_cetak);
    }

public function ajukanDenda(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $query = Denda::whereIn('status_laporan', ['Belum Diajukan', 'Ditolak']);

    if ($bulan) {
        $query->whereMonth('tanggal_bayar', $bulan);
    }

    if ($tahun) {
        $query->whereYear('tanggal_bayar', $tahun);
    }

    $query->update([
        'status_laporan' => 'Sedang Diajukan'
    ]);

    return back()->with('success', 'Laporan denda berhasil diajukan.');
}

//     public function ajukanDenda()
// {
//     Denda::whereIn('status_laporan', ['Belum Diajukan', 'Ditolak'])
//         ->update([
//             'status_laporan' => 'Sedang Diajukan'
//         ]);

//     return back()->with('success', 'Laporan denda berhasil diajukan.');
// }

   public function setujuDendaItem($id)
{
    Denda::where('id_denda', $id)->update([
        'status_laporan' => 'Disetujui'
    ]);

    return back()->with('success', 'Data denda disetujui.');
}

public function tolakDendaItem(Request $request, $id)
{
    $request->validate([
        'alasan' => 'required'
    ]);

    Denda::where('id_denda', $id)->update([
        'status_laporan' => 'Ditolak',
        'alasan_penolakan' => $request->alasan
    ]);

    return back()->with('success', 'Data denda ditolak.');
}

public function setujuSemuaDenda(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $data = Denda::where('status_laporan', 'Sedang Diajukan')
        ->when($bulan, fn($q) => $q->whereMonth('tanggal_bayar', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal_bayar', $tahun))
        ->get();

    if ($data->isEmpty()) {
        return back()->with('error', 'Tidak ada data untuk diarsipkan.');
    }

    $arsip = ArsipLaporan::create([
        'jenis_laporan' => 'denda',
        'periode_bulan' => $bulan,
        'periode_tahun' => $tahun,
        'tanggal_disetujui' => now(),
    ]);

    foreach ($data as $item) {
    $arsip->detail()->create([
        'no_pinjam'    => $item->no_pinjam,
        'nama_anggota' => $item->nama_anggota,
        'judul_buku' => $item->judul_buku,
        'total_denda'  => $item->total_denda,
        'status_denda' => $item->status,   // ✅ mapping status denda
        'tanggal_bayar'=> $item->tanggal_bayar,
    ]);
}

    Denda::whereIn('id_denda', $data->pluck('id_denda'))
        ->update([
            'status_laporan' => 'Disetujui'
        ]);

    return back()->with('success', 'Arsip denda berhasil dibuat.');
}

    // public function setujuSemuaDenda()
    // {
    //     Denda::where('status_laporan', 'Sedang Diajukan')
    //         ->update(['status_laporan' => 'Disetujui']);

    //     return back();
    // }

public function tolakSemuaDenda(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $query = Denda::where('status_laporan', 'Sedang Diajukan');

    if ($bulan) {
        $query->whereMonth('tanggal_bayar', $bulan);
    }

    if ($tahun) {
        $query->whereYear('tanggal_bayar', $tahun);
    }

    $query->update([
        'status_laporan' => 'Ditolak',
        'alasan_penolakan' => 'Data tidak valid'
    ]);

    return back()->with('success', 'Semua data denda ditolak.');
}

    // public function tolakSemuaDenda()
    // {
    //     Denda::where('status_laporan', 'Sedang Diajukan')
    //         ->update([
    //             'status_laporan' => 'Ditolak',
    //             'alasan_penolakan' => 'Data tidak valid'
    //         ]);

    //     return back();
    // }


public function exportPdf($jenis)
{
    $data = [];
    $judul = '';

// ===================== FORMAT KODE DOKUMEN =====================
    $bulan = request('bulan') ?? date('m');
    $tahun = request('tahun') ?? date('Y');

    $bulanFormat = str_pad($bulan, 2, '0', STR_PAD_LEFT);

    switch($jenis){

        case 'peminjaman':
            $prefix = 'LP-PMJ';
            break;

        case 'pengembalian':
            $prefix = 'LP-PGB';
            break;

        case 'denda':
            $prefix = 'LP-DND';
            break;

        case 'anggota':
            $prefix = 'LP-AGT';
            break;

        case 'stok_buku':
            $prefix = 'LP-STK';
            break;

        default:
            $prefix = 'LP-DOC';
    }

    $kode = $prefix . '-' . $tahun . '-' . $bulanFormat;


    // ===================== STOK BUKU =====================
    if ($jenis == 'stok_buku') {

        $data = Buku::all();
        $judul = 'LAPORAN STOK BUKU';

        $pdf = Pdf::loadView('laporan.pdf.stok_buku', compact('data','judul', 'kode'))
                  ->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-stok-buku.pdf');
    }

    // ===================== ANGGOTA =====================
    if ($jenis == 'anggota') {

        $data = Anggota::all();
        $judul = 'LAPORAN DATA ANGGOTA';

        $pdf = Pdf::loadView('laporan.pdf.anggota', compact('data','judul','kode'))
                  ->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-anggota.pdf');
    }

    // ===================== PEMINJAMAN =====================
    if ($jenis == 'peminjaman') {

        // $data = Peminjaman::all();
        $query = Peminjaman::query();

if (request('bulan')) {
    $query->whereMonth('tanggal_pinjam', request('bulan'));
}

if (request('tahun')) {
    $query->whereYear('tanggal_pinjam', request('tahun'));
}

$data = $query->get();
        $judul = 'LAPORAN PEMINJAMAN';

         $boleh_cetak = $data->count() > 0 &&
                   $data->where('status_laporan', '!=', 'Disetujui')->count() == 0;

    if (!$boleh_cetak) {
        return back()->with('error', 'Laporan belum disetujui semua!');
    }

        $pdf = Pdf::loadView('laporan.pdf.peminjaman', compact('data','judul','kode'))
                  ->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-peminjaman.pdf');
    }

    // ===================== PENGEMBALIAN =====================
    if ($jenis == 'pengembalian') {

        // $data = Pengembalian::all();
        $query = Pengembalian::query();

if (request('bulan')) {
    $query->whereMonth('tanggal_kembali', request('bulan'));
}

if (request('tahun')) {
    $query->whereYear('tanggal_kembali', request('tahun'));
}

$data = $query->get();
        $judul = 'LAPORAN PENGEMBALIAN';

         $boleh_cetak = $data->count() > 0 &&
                   $data->where('status_laporan', '!=', 'Disetujui')->count() == 0;

    if (!$boleh_cetak) {
        return back()->with('error', 'Laporan belum disetujui semua!');
    }

        $pdf = Pdf::loadView('laporan.pdf.pengembalian', compact('data','judul','kode'))
                  ->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-pengembalian.pdf');
    }

    // ===================== DENDA =====================
    if ($jenis == 'denda') {

    $query = Denda::query();

    if (request('bulan')) {
        $query->whereMonth('tanggal_bayar', request('bulan'));
    }

    if (request('tahun')) {
        $query->whereYear('tanggal_bayar', request('tahun'));
    }

    $data = $query->get();

    $judul = 'LAPORAN DENDA';

    $total_uang_denda = $data->where('status', 'Lunas')->sum('total_denda');

    $boleh_cetak = $data->count() > 0 &&
        $data->where('status_laporan', '!=', 'Disetujui')->count() == 0;

    if (!$boleh_cetak) {
        return back()->with('error', 'Laporan belum disetujui semua!');
    }

    $pdf = Pdf::loadView('laporan.pdf.denda', compact('data','judul','total_uang_denda','kode'))
              ->setPaper('A4', 'landscape');

    return $pdf->stream('laporan-denda.pdf');
}

    abort(404, 'Jenis laporan tidak ditemukan');
}
}