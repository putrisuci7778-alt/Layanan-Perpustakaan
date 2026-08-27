<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Penting untuk enkripsi password

class AuthController extends Controller
{
    // 1. MENAMPILKAN HALAMAN LOGIN
    public function showLogin() {
        return view('auth.login');
    }

    // 2. MENAMPILKAN HALAMAN REGISTER (Untuk Peminjam)
//     public function showRegister() {
//         return view('auth.register');
//     }

//     // 3. PROSES PENDAFTARAN PEMINJAM
//    public function register(Request $request) {
//     $request->validate([
//         'name' => 'required|string|max:255',
//         'nis' => 'required|unique:users,nis',
//         'email' => 'required|email|unique:users,email',
//         'password' => 'required|min:6|confirmed', // 'confirmed' mencari input bernama password_confirmation
//     ]);

//     User::create([
//         'name' => $request->name,
//         'email' => $request->email,
//         'nis' => $request->nis,
//         'password' => Hash::make($request->password),
//         'role' => 'peminjam',
//     ]);

//     return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan Login.');
// }
    // 4. PROSES PENGECEKAN LOGIN (Full Version)
public function login(Request $request)
{
    $request->validate([
        'login' => 'required',
        'password' => 'required',
    ]);

    $login = $request->login;

    // Cek login berdasarkan username atau NIS
    $field = is_numeric($login) ? 'nis' : 'username';

    $credentials = [
        $field => $login,
        'password' => $request->password,
    ];

    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role == 'admin') {
            return redirect()->route('dashboard');
        }

        elseif ($user->role == 'kepala') {
            return redirect()->route('kepala.dashboard');
        }

        elseif ($user->role == 'peminjam') {
            return redirect()->route('peminjam.katalog');
        }

        return redirect('/');
    }

    return back()->with('loginError', 'Username/NIS atau Password salah!');
}

    
// public function login(Request $request)
// {
//     $request->validate([
//         'login' => 'required',
//         'password' => 'required',
//     ]);

//     $login = $request->login;
//     $password = $request->password;

//     // 🔥 CEK: email atau NIS
//     if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
//         // ADMIN / KEPALA
//         $credentials = [
//             'email' => $login,
//             'password' => $password
//         ];
//     } else {
//         // 🔥 PEMINJAM → otomatis jadi email
//         $credentials = [
//             'email' => $login . '@perpus.com',
//             'password' => $password
//         ];
//     }

//     if (Auth::attempt($credentials)) {
//         $request->session()->regenerate();

//         $user = Auth::user();

//         if ($user->role == 'admin') {
//             return redirect()->route('dashboard');
//         } elseif ($user->role == 'kepala') {
//             return redirect()->route('kepala.dashboard');
//         } elseif ($user->role == 'peminjam') {
//             return redirect()->route('peminjam.katalog');
//         }

//         return redirect('/');
//     }

//     return back()->with('loginError', 'Email/NIS atau Password salah!');
// }
    // 5. PROSES LOGOUT
    public function logout(Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    
    return redirect('/login')->withHeaders([
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'Pragma' => 'no-cache',
        'Expires' => '0',
    ]);
}
}