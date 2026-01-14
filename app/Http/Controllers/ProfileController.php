<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Facade Auth
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // 1. Tampilkan Form Edit
    public function edit()
    {
        return view('profile.edit', [
            // Menggunakan Auth::user() lebih disukai oleh ekstensi Intelephense
            'user' => Auth::user()
        ]);
    }

    // 2. Proses Update Data
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user(); // Mengambil data user yang sedang login

        // Validasi
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Rule unique menggunakan Auth::id() untuk menghindari garis merah
            'email' => ['required', 'email', Rule::unique('users')->ignore(Auth::id())],
            'password' => ['nullable', 'min:5', 'confirmed'],
        ]);

        // Update Data User
        // Menggunakan mapping: input 'name' ke kolom 'nama_lengkap'
        $user->nama_lengkap = $request->name;
        $user->email = $request->email;

        // Cek jika user mengisi password baru
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save(); // Simpan perubahan ke database

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
