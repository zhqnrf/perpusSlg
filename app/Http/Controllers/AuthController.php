<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan form login
   public function showLoginForm()
{
    // CUKUP cek user_id saja, biar konsisten sama checkAuth()
    if (session()->has('user_id')) {
        return redirect()->route('admin.landing');
    }

    return view('auth.login');
}


    // Proses login kustom
public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {

        session()->put('user_id', $user->id);
        session()->put('user_name', $user->name);
        session()->put('user_role', $user->role ?? 'user');

        return redirect()->route('admin.landing')
            ->with('ok', 'Selamat datang kembali, ' . $user->name . '!');
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
}



    // Proses logout
  public function logout(Request $request)
{
    session()->forget(['user_id', 'user_name', 'user_role']);
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')
        ->with('ok', 'Anda telah berhasil logout.');
}

}
