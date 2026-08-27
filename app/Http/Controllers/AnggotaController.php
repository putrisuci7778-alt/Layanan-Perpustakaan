<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Anggota;
use App\Models\User;


class AnggotaController extends Controller
{
    // 🔹 TAMPIL DATA
    public function index()
    {
        $data = Anggota::all();
        return view('admin.anggota.index', compact('data'));
    }

    // 🔹 FORM TAMBAH
    public function create()
    {
        return view('admin.anggota.create');
    }

    // 🔹 SIMPAN DATA
   public function store(Request $request)
{
    // VALIDASI (biar rapi)
    $request->validate([
        'nama_anggota' => 'required',
        'nis' => 'required|unique:anggota,nis',
    ]);

    // 🔥 1. BUAT USER LOGIN
    $user = User::create([
        'name' => $request->nama_anggota,
        'username' => $request->nis, // pakai NIS
        'nis' => $request->nis,
        'password' => Hash::make('peminjam123'), // default password
        'role' => 'peminjam',
    ]);

    // 🔥 2. SIMPAN ANGGOTA + RELASI
    Anggota::create([
        'id_user' => $user->id_user, // 🔥 kunci utama
        'nis' => $request->nis,
        'nama_anggota' => $request->nama_anggota,
        'jenis_kelamin' => $request->jenis_kelamin,
        'kelas' => $request->kelas,
        'umur' => $request->umur,
        'no_telepon' => $request->no_telepon,
    ]);

    return redirect('/anggota')
    ->with('success', 'Anggota dan akun berhasil dibuat')
     ->with('password_baru', 'peminjam123');

}

    // 🔹 FORM EDIT
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('admin.anggota.edit', compact('anggota'));
    }

    // 🔹 UPDATE DATA
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $anggota->update([
            'nis' => $request->nis,
            'nama_anggota' => $request->nama_anggota,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'umur' => $request->umur,
            'no_telepon' => $request->no_telepon,
        ]);
        \App\Models\Peminjaman::where('id_anggota', $anggota->id_anggota)
        ->update(['nama_anggota' => $anggota->nama_anggota]);

        return redirect('/anggota')->with('success', 'Data berhasil diupdate');
    }

    // 🔹 HAPUS DATA
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        if ($anggota->user) {
        $anggota->user->delete();
    }
    
        $anggota->delete();

        return redirect('/anggota')->with('success', 'Data berhasil dihapus');
    }

    public function resetPassword($id)
{
    $anggota = Anggota::findOrFail($id);

    $user = User::findOrFail($anggota->id_user);

    $passwordDefault = 'resetpeminjam123';

    $user->password = Hash::make($passwordDefault);

    $user->save();

    return back()
        ->with('success', 'Password peminjam berhasil direset!')
        ->with('password_baru', $passwordDefault);
}
}
