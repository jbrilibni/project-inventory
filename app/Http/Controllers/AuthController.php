<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('user_id')) return redirect()->route('dashboard');
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'pass'     => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'pass.required'     => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->pass, $user->pass)) {
            return back()->withErrors(['login' => 'Username atau password salah.'])->withInput();
        }

        session([
            'user_id'   => $user->id,
            'username'  => $user->username,
            'role'      => $user->role,
        ]);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:user,username|max:100',
            'pass'     => 'required|min:6|confirmed',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan.',
            'pass.required'     => 'Password wajib diisi.',
            'pass.min'          => 'Password minimal 6 karakter.',
            'pass.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'username' => $request->username,
            'pass'     => Hash::make($request->pass),
            'role'     => 'user',
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }
}
