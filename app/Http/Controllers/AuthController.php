<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'status' => 'required|in:siswa,guru',
        ]);

        if ($request->status === 'siswa') {
            $request->validate([
                'nisn' => 'required',
                'kelas' => 'required',
            ]);
        }

        if ($request->status === 'guru') {
            $request->validate([
                'nip' => 'required',
            ]);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'status' => $request->status,
            'nisn' => $request->status === 'siswa' ? $request->nisn : null,
            'kelas' => $request->status === 'siswa' ? $request->kelas : null,
            'nip' => $request->status === 'guru' ? $request->nip : null,
            'role' => 'peminjam',
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email','password'))) {
            $request->session()->regenerate();

            if (auth()->user()->role === 'admin') {
                return redirect('/admin/dashboard');
            }

            if (auth()->user()->role === 'petugas') {
                return redirect('/petugas/dashboard');
            }

            return redirect('/peminjam/alat');

        }

        return back()->withErrors([
            'email' => 'Login gagal'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
