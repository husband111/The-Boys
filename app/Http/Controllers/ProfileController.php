<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    // 1. Menampilkan Halaman Profil
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    // 2. Menampilkan Form Edit Profil
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // 3. Memproses Update Data Diri Pengguna
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi data input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            // Pastikan email unik, kecuali untuk email pengguna saat ini
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id, 
            'phone' => 'nullable|string|max:20',
        ]);

        // Simpan perubahan
        $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    // 4. Memproses Update Kata Sandi Pengguna
    public function updatePassword(Request $request)
    {
        // Validasi dan otentikasi kata sandi lama
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = Auth::user();
        
        // Simpan kata sandi baru
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Kata sandi berhasil diubah!');
    }
}