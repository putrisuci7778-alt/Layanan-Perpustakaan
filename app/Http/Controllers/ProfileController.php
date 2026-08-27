<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{

public function edit()
    {
        return view('profile', ['user' => auth()->user()]);
    }
//     public function edit()
// {
//     $user = Auth::user();

//     if ($user->role == 'peminjam') {
//         return view('peminjam.profile', compact('user'));
//     } else {
//         return view('admin.profile', compact('user'));
//     }
// }

public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Data
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id_user . ',id_user',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // 2. Logika Update Foto
if ($request->hasFile('foto')) {
    // 1. Ambil file-nya
    $file = $request->file('foto');
    
    // 2. Buat nama unik agar tidak bentrok
    $nama_file = time() . "_" . $file->getClientOriginalName();
    
    // 3. Simpan ke storage/app/public/profile
    // Parameter ketiga 'public' itu WAJIB agar Laravel tahu kita pakai disk public
    $file->storeAs('profile', $nama_file, 'public');
    
    // 4. Hapus foto lama (opsional tapi bagus untuk hemat storage)
    if ($user->foto && Storage::disk('public')->exists('profile/' . $user->foto)) {
        Storage::disk('public')->delete('profile/' . $user->foto);
    }

    // 5. Masukkan nama file ke database
    $user->foto = $nama_file;
}

        // if ($request->hasFile('foto')) {
        //     // Hapus foto lama jika ada dan bukan foto default
        //     if ($user->foto && Storage::exists('public/profile/' . $user->foto)) {
        //         Storage::delete('public/profile/' . $user->foto);
        //     }

        //     // Upload foto baru
        //     $file = $request->file('foto');
        //     $nama_file = time() . "_" . $file->getClientOriginalName();
        //     $file->storeAs('public/profile', $nama_file);
            
        //     $user->foto = $nama_file;
        // }

        // 3. Update Data Dasar
        $user->name = $request->name;
        if ($user->role !== 'peminjam') {
        $user->username = $request->username;
         }
        $user->username = $request->username;

        // 4. Update Password (Hanya jika diisi & bukan peminjam)
        if ($request->filled('password') && $user->role != 'peminjam') {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

//   public function update(Request $request)
// {
//     $user = Auth::user();

//     $request->validate([
//         'name' => 'required|string|max:255',
//         'username' => 'required|string|email|max:255|unique:users,username,' . $user->id,
//         'password' => 'nullable|string|min:8|confirmed',
//     ]);

//     $user->name = $request->name;
//     $user->username = $request->username;

//     if ($request->filled('password')) {
//         $user->password = Hash::make($request->password);
//     }

//     $user->save();

//     return back()->with('success', 'Profil berhasil diperbarui!');
// }
}