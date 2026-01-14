<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('auth.login');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'staff') {
                return redirect()->route('admin.dashboard.index');
            }

            return redirect()->intended('home');
        }

        return back()->withErrors([
            'email' => 'Email atau Password yang Anda masukan Salah.',
        ])->onlyInput('email');
    }
}
