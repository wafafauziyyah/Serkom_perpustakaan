<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register.index'); // Kita akan buat view ini di langkah 4
    }

    public function store(Request $request)
    {
        // 1. Validasi Input (Tetap pakai 'name' sesuai form HTML)
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email:dns|unique:users',
            'password' => 'required|min:5|max:255'
        ]);

        // 2. Simpan ke Database dengan Mapping Manual
        User::create([
            'nama_lengkap' => $request->name,  // <--- PENTING: Mapping dari input 'name' ke kolom 'nama_lengkap'
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
            // 'role' => 'peminjam' // Uncomment jika nanti Anda punya kolom role
        ]);

        // 3. Redirect ke halaman login
        return redirect()->route('login.index')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
