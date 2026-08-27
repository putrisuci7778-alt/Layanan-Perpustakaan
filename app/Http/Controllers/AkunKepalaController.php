<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AkunKepalaController extends Controller
{
    public function index()
    {
        $kepala = User::where('role', 'kepala')->get();

        return view('admin.akun_kepala.index', compact('kepala'));
    }

    public function create()
    {
        return view('admin.akun_kepala.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|min:6'
            ], [
                 'name.required'     => 'Nama lengkap wajib diisi.',
                 'username.required' => 'Username wajib diisi.',
                 'username.unique'   => 'Username sudah digunakan.',
                 'password.required' => 'Password wajib diisi.',
                 'password.min'      => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'role' => 'kepala',
            'password' => $request->password,
            // 'password' => Hash::make($request->password),
        ]);

       return redirect('/akun-kepala')
       ->with('success', 'Akun kepala berhasil ditambahkan')
       ->with('password_baru', $request->password);
    }

    public function edit($id)
    {
        $kepala = User::findOrFail($id);

        return view('admin.akun_kepala.edit', compact('kepala'));
    }

    public function update(Request $request, $id)
{
    $kepala = User::findOrFail($id);

    $request->validate([
    'name' => 'required',
    'username' => 'required|string|unique:users,username,' . $id . ',id_user',
]);

    $kepala->update([
        'name' => $request->name,
        'username' => $request->username,
    ]);

    return redirect('/akun-kepala')
        ->with('success', 'Data kepala berhasil diupdate');
}

    public function destroy($id)
    {
        $kepala = User::findOrFail($id);

        $kepala->delete();

        return redirect('/akun-kepala')
            ->with('success', 'Akun kepala berhasil dihapus');
    }

    public function resetPassword($id)
{
    $kepala = User::findOrFail($id);

    $passwordDefault = 'kepala123';

    $kepala->update([
        'password' => $passwordDefault,
        // 'password' => Hash::make($passwordDefault)
    ]);

    return back()
        ->with('success', 'Password berhasil direset')
        ->with('password_baru', $passwordDefault);
}
}