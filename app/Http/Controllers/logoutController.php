<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class logoutController extends Controller
{
   public function destroy(Request $request)
    {
        // 1. Logout User dari Guard 'web'
        Auth::guard('web')->logout();

        // 2. Invalidate Session (Hapus data sesi user)
        $request->session()->invalidate();

        // 3. Regenerate Token (Untuk keamanan CSRF)
        $request->session()->regenerateToken();

        // 4. Redirect ke Halaman Login atau Home
        return redirect()->route('home')->with('status', 'Anda berhasil logout');
    }
}
