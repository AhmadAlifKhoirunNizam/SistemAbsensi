<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
public function login(Request $request)
{
    // 1. Validasi
    $request->validate([
        'email' => 'required', 
        'password' => 'required'
    ]);

    // 2. Ambil input
    $user_input = $request->input('email');
    $password = $request->input('password');

    // 3. Proses Login
    if (Auth::attempt(['email' => $user_input, 'password' => $password])) {
        $request->session()->regenerate();
        
        // CUKUP SAMPAI SINI. Biar DashboardController yang ngatur siapa masuk mana.
        return redirect()->route('dashboard'); 
    }

    // 4. Kalau gagal login
    return back()->withErrors([
        'login_error' => 'Username atau password salah!!'
    ])->withInput();
}
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showLoginForm()
{
    return view('auth.login'); 
}

}
