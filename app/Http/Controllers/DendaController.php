<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Models\Denda;
use App\Models\ArsipLaporan;
use Carbon\Carbon;

class DendaController extends Controller
{
    public function index()
    {
        // Menampilkan status Belum Lunas di urutan paling atas
        $data = Denda::orderBy('status', 'desc')->get();
        return view('admin.denda.index', compact('data'));
    }

    public function proses($id)
    {
        $data = Denda::findOrFail($id);
        return view('admin.denda.proses', compact('data'));
    }

   public function update_bayar(Request $request, $id)
{
    $denda = Denda::findOrFail($id);
    
    $request->validate([
        'jumlah_bayar' => 'required|numeric|min:' . $denda->total_denda,
    ], [
        'jumlah_bayar.min' => 'Jumlah bayar tidak boleh kurang dari total tagihan.'
    ]);

    $total = $denda->total_denda;
    $bayar = $request->jumlah_bayar;
    $kembalian = $bayar - $total;

    $denda->update([
        'jumlah_bayar' => $bayar,
        'kembalian' => $kembalian,
        'status' => 'Lunas',
        'tanggal_bayar' => \Carbon\Carbon::now()
    ]);
    

    return redirect('/denda')->with('success', 'Pembayaran denda atas nama ' . $denda->nama_anggota . ' berhasil dilunasi!');
}


public function edit($id)
{
    $data = Denda::findOrFail($id);
    return view('admin.denda.edit', compact('data'));
}

public function update(Request $request, $id)
{
    $denda = Denda::findOrFail($id);

    $request->validate([
        'jumlah_bayar' => 'required|numeric|min:' . $denda->total_denda,
    ], [
        'jumlah_bayar.min' => 'Jumlah bayar tidak boleh kurang dari total tagihan.'
    ]);

    $total = $denda->total_denda;
    $bayar = $request->jumlah_bayar;
    $kembalian = $bayar - $total;

    // 🔥 UPDATE PEMBAYARAN
    $denda->update([
        'jumlah_bayar'   => $bayar,
        'kembalian'      => $kembalian,
        'status'         => 'Lunas',
        'tanggal_bayar'  => Carbon::now(),
    ]);

    // ======================================================
    // 🔥 JIKA DARI REVISI LAPORAN
    // ======================================================
    if ($request->from_laporan) {

    $denda->status_laporan = 'Belum Diajukan';
    $denda->alasan_penolakan = null;
    $denda->save();

    return redirect('/laporan/denda')
        ->with('success', 'Data denda berhasil direvisi');
}

    // ======================================================
    // 🔥 DEFAULT (CRUD biasa)
    // ======================================================
    $denda->status_laporan = 'Belum Diajukan';
    $denda->alasan_penolakan = null;
    $denda->save();

    return redirect('/denda')
        ->with('success', 'Data denda berhasil diperbarui!');
}

public function struk($id)
{
    $denda = DB::table('denda')
        ->where('id_denda', $id)
        ->firstOrFail();
 
    if (request('pdf')) {
        $pdf = Pdf::loadView('admin.denda.struk', compact('denda'));
 
        // Render dulu untuk tahu tinggi konten sesungguhnya
        $pdf->render();
        $dom = $pdf->getDomPDF();
 
        // Ambil tinggi canvas hasil render
        $canvas   = $dom->getCanvas();
        $tinggi   = 350;  // dalam points
        $lebar    = 204;                    // ~72mm, sesuai lebar struk
 
        // Set ulang ukuran kertas sesuai konten, lalu render ulang
        $pdf = Pdf::loadView('admin.denda.struk', compact('denda'))
                  ->setPaper([0, 0, $lebar, $tinggi], 'portrait');
 
        return $pdf->download('struk-denda-' . $denda->no_pinjam . '.pdf');
    }
 
    return view('admin.denda.struk', compact('denda'));
}
}